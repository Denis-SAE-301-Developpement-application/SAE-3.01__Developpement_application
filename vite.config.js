import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/script_index.js', 'resources/css/style_index.css' , 'resources/js/script_about.js', 'resources/css/style_about.css' , 'resources/css/css_structure/style_begin.css' , 'resources/js/js_structure/script_begin.js', 'resources/css/style_for_us.css' , 'resources/js/script_for_us.js' , 'resources/css/style_form_question.css' , 'resources/js/script_form_question.js' ,'resources/css/style_user_page.css' , 'resources/js/script_user_page.js' ],
            refresh: true,
        }),
    ],
});
