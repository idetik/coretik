/**
 * Entry of the prebuilt bundle (dist/forms.min.js, npm run build:forms) enqueued by Coretik\Services\Forms\Scripts:
 * the forms scripts exposed as the window.CoretikForms global, for the themes that do not build them.
 *
 *   CoretikForms.configure({ ajaxUrl, messages });
 *   CoretikForms.init(document);
 *   CoretikForms.FieldFactory.register((dom) => dom.matches('[data-field-type="map"]'), class extends CoretikForms.AbstractField {});
 *
 * A theme importing the sources (index.js) in its own build must not enqueue this bundle too.
 */
import Forms, * as exported from './index.js';

if (!window.CoretikForms) {
    Object.keys(exported).forEach((name) => {
        if ('default' !== name && !(name in Forms)) {
            Forms[name] = exported[name];
        }
    });
    window.CoretikForms = Forms;
}
