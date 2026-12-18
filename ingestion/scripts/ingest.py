
import hashlib
import logging
import os
from decimal import Decimal, InvalidOperation
from pathlib import Path

import pandas as pd
from dotenv import load_dotenv
from sqlalchemy import create_engine, text
from sqlalchemy.engine import URL


# ============================================================
# 1. CONFIGURATION
# ============================================================

# Emplacement du script :
# projet/ingestion/scripts/ingest.py

SCRIPT_DIR = Path(__file__).resolve().parent
PROJECT_ROOT = SCRIPT_DIR.parent.parent

DATASET_DIR = PROJECT_ROOT / "ingestion" / "datasets"

CSV_FILES = {
    "texte": DATASET_DIR / "contenus_textes.csv",
    "image": DATASET_DIR / "contenus_images.csv",
    "audio": DATASET_DIR / "contenus_audios.csv",
}

logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s [%(levelname)s] %(message)s"
)

logger = logging.getLogger(__name__)


# ============================================================
# 2. CONNEXION POSTGRESQL
# ============================================================

load_dotenv(PROJECT_ROOT / ".env")

db_url = URL.create(
    drivername="postgresql+psycopg",
    username=os.getenv("DB_USERNAME"),
    password=os.getenv("DB_PASSWORD"),
    host=os.getenv("DB_HOST", "127.0.0.1"),
    port=int(os.getenv("DB_PORT", "5432")),
    database=os.getenv("DB_DATABASE"),
)

engine = create_engine(
    db_url,
    pool_pre_ping=True,
)


# ============================================================
# 3. REFERENTIELS : CATEGORIES ET TAGS
# ============================================================

CATEGORIES = {
    1: "texte",
    2: "image",
    3: "audio",
}

TAGS = {
    1: "stabilise_anxiete",
    2: "stabilise_lucidite",
}


def initialize_reference_tables(connection):
    """
    Insère les catégories et tags avec leurs identifiants fixes.
    Vérifie qu'aucun identifiant n'est déjà attribué à un
    autre nom et inversement.
    """

    for category_id, name in CATEGORIES.items():

        connection.execute(
            text("""
                INSERT INTO categories_contenu (id, nom)
                VALUES (:id, :nom)
                ON CONFLICT (id) DO NOTHING
            """),
            {"id": category_id, "nom": name}
        )

        existing = connection.execute(
            text("""
                SELECT id, nom
                FROM categories_contenu
                WHERE id = :id OR nom = :nom
            """),
            {"id": category_id, "nom": name}
        ).mappings().all()

        if len(existing) != 1 or (
            existing[0]["id"] != category_id
            or existing[0]["nom"] != name
        ):
            raise ValueError(
                f"Conflit de catégorie : ID={category_id}, nom={name}"
            )

    for tag_id, name in TAGS.items():

        connection.execute(
            text("""
                INSERT INTO tags (id, nom)
                VALUES (:id, :nom)
                ON CONFLICT (id) DO NOTHING
            """),
            {"id": tag_id, "nom": name}
        )

        existing = connection.execute(
            text("""
                SELECT id, nom
                FROM tags
                WHERE id = :id OR nom = :nom
            """),
            {"id": tag_id, "nom": name}
        ).mappings().all()

        if len(existing) != 1 or (
            existing[0]["id"] != tag_id
            or existing[0]["nom"] != name
        ):
            raise ValueError(
                f"Conflit de tag : ID={tag_id}, nom={name}"
            )

    # Synchronisation des séquences PostgreSQL
    # afin d'éviter une collision lors des prochaines insertions.

    for table in ("categories_contenu", "tags"):

        connection.execute(
            text(f"""
                SELECT setval(
                    pg_get_serial_sequence('{table}', 'id'),
                    COALESCE((SELECT MAX(id) FROM {table}), 1),
                    EXISTS (SELECT 1 FROM {table})
                )
            """)
        )

    logger.info("Catégories et tags initialisés.")


# ============================================================
# 4. LECTURE DES CSV
# ============================================================

def load_csv(file_path):
    """
    Lecture des CSV :
    - séparateur ;
    - encodage UTF-8 avec ou sans BOM ;
    - toutes les valeurs initialement lues en texte.
    """

    if not file_path.exists():
        raise FileNotFoundError(
            f"Fichier CSV introuvable : {file_path}"
        )

    df = pd.read_csv(
        file_path,
        sep=";",
        encoding="utf-8-sig",
        dtype=str,
        keep_default_na=False,
        quotechar='"',
        on_bad_lines="error",
    )

    df.columns = df.columns.str.strip()

    logger.info(
        "%s : %s lignes chargées.",
        file_path.name,
        len(df)
    )

    return df


# ============================================================
# 5. NORMALISATION ET VALIDATION
# ============================================================

def clean_string(value):
    if value is None:
        return None

    value = str(value).strip()

    if not value:
        return None

    return value


def parse_decimal(value, column_name):
    try:
        number = Decimal(str(value).strip())

        if not number.is_finite():
            raise ValueError()

        number = number.quantize(Decimal("0.01"))

        if number < Decimal("-1") or number > Decimal("1"):
            raise ValueError()

        return number

    except (InvalidOperation, ValueError):
        raise ValueError(
            f"Valeur invalide pour {column_name} : {value}"
        )


def parse_boolean(value):
    normalized = str(value).strip().lower()

    if normalized in ("true", "1", "yes"):
        return True

    if normalized in ("false", "0", "no"):
        return False

    raise ValueError(f"Booléen invalide : {value}")


def normalize_file_path(value, category):
    value = clean_string(value)

    if value is None:
        return None

    # Les URL des images restent inchangées.
    if value.startswith(("http://", "https://")):
        return value

    # Les chemins locaux sont stockés depuis la racine
    # du projet.
    if category == 3:
        normalized = value.replace("\\", "/").lstrip("/")

        if normalized.startswith("ingestion/"):
            return normalized

        if normalized.startswith("audio/"):
            return f"ingestion/{normalized}"

        raise ValueError(
            f"Chemin audio inattendu : {value}"
        )

    return value


def validate_content(row, category_id, category, row_number):

    title = clean_string(row.get("titre"))
    file_path = normalize_file_path(
        row.get("chemin_fichier"),
        category_id
    )
    content_text = clean_string(row.get("texte"))
    author = clean_string(row.get("auteur"))

    # Les textes ne possèdent pas de titre dans le CSV.
    if category == "texte" and title is None:
        title = f"Texte {row_number:03d}"

    if title is None:
        raise ValueError(
            f"{category} ligne {row_number} : titre manquant."
        )

    if len(title) > 150:
        raise ValueError(
            f"Titre trop long : {title[:50]}..."
        )

    if author is not None and len(author) > 100:
        raise ValueError(
            f"Auteur trop long : {author}"
        )

    if file_path is not None and len(file_path) > 255:
        raise ValueError(
            f"Chemin trop long : {file_path}"
        )

    if content_text is None and file_path is None:
        raise ValueError(
            f"{category} ligne {row_number} : "
            "contenu sans texte ni fichier."
        )

    valence = parse_decimal(row["valence"], "valence")
    arousal = parse_decimal(row["arousal"], "arousal")

    actif = parse_boolean(row["actif"])

    csv_category_id = int(row["categorie_id"])

    if csv_category_id != category_id:
        raise ValueError(
            f"Catégorie incorrecte dans {category}, "
            f"ligne {row_number} : {csv_category_id}"
        )

    return {
        "titre": title,
        "chemin_fichier": file_path,
        "texte": content_text,
        "valence": valence,
        "arousal": arousal,
        "auteur": author,
        "actif": actif,
        "categorie_id": category_id,
    }


# ============================================================
# 6. IDEMPOTENCE ET INSERTION DES CONTENUS
# ============================================================

def get_content_fingerprint(content):
    """
    Empreinte déterministe permettant de retrouver un contenu
    déjà importé à partir de ses données métier.
    """

    fields = [
        content["titre"],
        content["chemin_fichier"],
        content["texte"],
        str(content["valence"]),
        str(content["arousal"]),
        content["auteur"],
        str(content["categorie_id"]),
    ]

    raw = "\x1f".join(
        value if value is not None else ""
        for value in fields
    )

    return hashlib.sha256(raw.encode("utf-8")).hexdigest()


def find_existing_content(connection, content):
    """
    Recherche un contenu strictement identique.
    Permet de ne pas réinsérer les mêmes données.
    """

    return connection.execute(
        text("""
            SELECT id
            FROM contenus
            WHERE titre = :titre
              AND chemin_fichier IS NOT DISTINCT FROM :chemin_fichier
              AND texte IS NOT DISTINCT FROM :texte
              AND valence = :valence
              AND arousal = :arousal
              AND auteur IS NOT DISTINCT FROM :auteur
              AND categorie_id = :categorie_id
            ORDER BY id
            LIMIT 1
        """),
        content
    ).scalar_one_or_none()


def insert_content(connection, content):

    existing_id = find_existing_content(
        connection,
        content
    )

    if existing_id is not None:
        return existing_id, False

    result = connection.execute(
        text("""
            INSERT INTO contenus (
                titre,
                chemin_fichier,
                texte,
                valence,
                arousal,
                auteur,
                actif,
                categorie_id,
                created_at,
                updated_at
            )
            VALUES (
                :titre,
                :chemin_fichier,
                :texte,
                :valence,
                :arousal,
                :auteur,
                :actif,
                :categorie_id,
                CURRENT_TIMESTAMP,
                CURRENT_TIMESTAMP
            )
            RETURNING id
        """),
        content
    )

    return result.scalar_one(), True


# ============================================================
# 7. ATTRIBUTION DES TAGS
# ============================================================

def get_tags_for_content(valence, arousal):

    associated_tags = []

    # Tag 1 : stabilisation de l'anxiété
    if (
        Decimal("0") <= valence <= Decimal("1")
        and Decimal("-0.5") <= arousal <= Decimal("0")
    ):
        associated_tags.append(1)

    # Tag 2 : stabilisation de la lucidité
    if (
        Decimal("0") <= valence <= Decimal("1")
        and Decimal("0") <= arousal <= Decimal("0.5")
    ):
        associated_tags.append(2)

    return associated_tags


def insert_content_tags(connection, content_id, tag_ids):

    for tag_id in tag_ids:

        connection.execute(
            text("""
                INSERT INTO contenus_tags (
                    contenu_id,
                    tag_id
                )
                VALUES (
                    :contenu_id,
                    :tag_id
                )
                ON CONFLICT (contenu_id, tag_id)
                DO NOTHING
            """),
            {
                "contenu_id": content_id,
                "tag_id": tag_id,
            }
        )


# ============================================================
# 8. INGESTION D'UN CSV
# ============================================================

def ingest_file(connection, category, file_path):

    category_ids = {
        "texte": 1,
        "image": 2,
        "audio": 3,
    }

    category_id = category_ids[category]

    df = load_csv(file_path)

    required_columns = {
        "titre",
        "chemin_fichier",
        "texte",
        "valence",
        "arousal",
        "auteur",
        "actif",
        "categorie_id",
    }

    missing_columns = required_columns - set(df.columns)

    if missing_columns:
        raise ValueError(
            f"Colonnes manquantes dans {file_path.name} : "
            f"{missing_columns}"
        )

    inserted = 0
    skipped = 0
    associations = 0

    for index, row in df.iterrows():

        row_number = index + 1

        content = validate_content(
            row,
            category_id,
            category,
            row_number
        )

        content_id, was_inserted = insert_content(
            connection,
            content
        )

        if was_inserted:
            inserted += 1
        else:
            skipped += 1

        tag_ids = get_tags_for_content(
            content["valence"],
            content["arousal"]
        )

        insert_content_tags(
            connection,
            content_id,
            tag_ids
        )

        associations += len(tag_ids)

    logger.info(
        "%s : %s insérés, %s déjà présents, "
        "%s associations traitées.",
        category,
        inserted,
        skipped,
        associations
    )

    return inserted, skipped


# ============================================================
# 9. EXECUTION PRINCIPALE
# ============================================================

def main():

    logger.info("Début de l'ingestion.")

    total_inserted = 0
    total_skipped = 0

    try:

        with engine.begin() as connection:

            # Étape 1 : référentiels
            initialize_reference_tables(connection)

            # Étape 2 : contenus et associations
            for category, file_path in CSV_FILES.items():

                inserted, skipped = ingest_file(
                    connection,
                    category,
                    file_path
                )

                total_inserted += inserted
                total_skipped += skipped

        logger.info("Ingestion terminée avec succès.")
        logger.info("Nouveaux contenus : %s", total_inserted)
        logger.info("Contenus déjà présents : %s", total_skipped)

    except Exception:
        logger.exception(
            "Erreur pendant l'ingestion. "
            "La transaction a été annulée."
        )
        raise

    finally:
        engine.dispose()


if __name__ == "__main__":
    main()

