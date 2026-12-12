/* La partie sur le formulaire */
    document.getElementById('moodlinerForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const form = e.target;

      const q1 = form.querySelector('input[name="q1"]:checked');
      const q2 = form.querySelector('input[name="q2"]:checked');
      const q3 = form.querySelector('input[name="q3"]:checked');
      const q4 = form.querySelector('input[name="q4"]:checked');
      const q5 = form.querySelector('input[name="q5"]:checked');

      const x = (parseFloat(q1.dataset.x) + parseFloat(q3.dataset.x)) / 2;
      const y = (parseFloat(q2.dataset.y) + parseFloat(q3.dataset.y)) / 2;

      const tags = [];
      if (q4.dataset.tag) tags.push(q4.dataset.tag);
      if (q5.dataset.tag) tags.push(q5.dataset.tag);

      document.getElementById('resultat').textContent = JSON.stringify({
        valence_X: x,
        arousal_Y: y,
        tags: tags
      }, null, 2);
    });

    document.getElementById('moodlinerForm').addEventListener('reset', function() {
      document.getElementById('resultat').textContent = '';
    });
    

