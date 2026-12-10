// Prebuilt bundle (src/Services/Forms/dist/forms.min.js) enqueued by Coretik\Services\Forms\Scripts.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { build } from 'esbuild';
import { server, flush, html } from './setup.mjs';

const root = fileURLToPath(new URL('../../', import.meta.url));
const bundlePath = `${root}src/Services/Forms/dist/forms.min.js`;
const bundle = readFileSync(bundlePath, 'utf8');

test('the committed bundle is built from the current sources (npm run build:forms)', async () => {
    // Same options as the build:forms script of package.json
    const result = await build({
        entryPoints: [`${root}src/Services/Forms/scripts/global.js`],
        bundle: true,
        minify: true,
        format: 'iife',
        target: 'es2018',
        legalComments: 'none',
        banner: { js: '/* Coretik forms scripts, built from src/Services/Forms/scripts (npm run build:forms): do not edit */' },
        write: false
    });
    assert.equal(bundle, result.outputFiles[0].text, 'Outdated bundle: run npm run build:forms and commit dist/forms.min.js');
});

test('the bundle exposes the CoretikForms global, which drives the forms', async () => {
    new Function(bundle)();
    const Forms = window.CoretikForms;

    for (const name of ['init', 'configure', 'fetch', 'container', 'FieldFactory', 'AbstractField', 'JsonForm', 'TunnelForm', 'settings']) {
        assert.ok(Forms[name], `CoretikForms.${name}`);
    }

    Forms.configure({ ajaxUrl: '/wp-admin/admin-ajax.php', messages: { next: 'Suivant' } });
    assert.equal(Forms.settings.ajaxUrl, '/wp-admin/admin-ajax.php');
    assert.equal(Forms.settings.messages.next, 'Suivant');

    html(`
<form id="form-contact-1" data-form-id="contact" data-form novalidate>
    <input type="hidden" name="coretik-form-contact[form_id]" value="contact">
    <div data-form-errors></div>
    <div data-form-success data-success-message="Merci"></div>
    <div data-field="email"><input type="email" name="coretik-form-contact[email]" value="a@example.test"></div>
    <button type="submit">OK</button>
</form>`);
    const forms = await Forms.init(document);
    assert.equal(forms.length, 1);

    server.reset();
    server.answer({ valid: true, values: [], data: {} });
    document.querySelector('form').dispatchEvent(new window.Event('submit', { cancelable: true }));
    await flush(20);
    assert.equal(server.requests.length, 1);
    assert.equal(server.requests[0].url, '/wp-admin/admin-ajax.php', 'ajaxUrl of the settings');

    // Loaded twice (e.g. inline and by URL): the first global is kept
    new Function(bundle)();
    assert.equal(window.CoretikForms, Forms);
});
