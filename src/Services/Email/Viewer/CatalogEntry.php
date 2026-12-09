<?php

namespace Coretik\Services\Email\Viewer;

/**
 * A mail listed by the emails viewer, found by MailCatalog::discover() or added with MailCatalog::addMail():
 *
 * #[CatalogEntry('Mot de passe oublié', group: 'Compte', description: 'Lien de réinitialisation.', trigger: 'Automatique')]
 * class PasswordReset extends Mail { … }
 *
 * The sample mail is built from the context of the viewer: SampleMail::sample() when the class implements it,
 * otherwise its constructor arguments are taken from the context (MailCatalog::autowire()).
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final class CatalogEntry
{
    /**
     * @param string $label name in the list, the class name by default ("Password reset")
     * @param string $group heading of the list, the current group of the catalog by default
     * @param string|null $key identifier in the viewer URLs, from the class name by default (MailCatalog::keyOf())
     */
    public function __construct(
        public readonly string $label = '',
        public readonly string $group = '',
        public readonly string $description = '',
        public readonly string $trigger = '',
        public readonly ?string $key = null,
    ) {
    }
}
