<?php

namespace Coretik\Services\Email\Viewer;

/**
 * Mail building its own sample for the emails viewer, when its constructor arguments cannot be taken from the context
 * (fake link, text typed by the team, sample order never saved…)
 */
interface SampleMail
{
    /**
     * @param array<string, mixed> $context context of the viewer (MailCatalog::context())
     * @return static|null null: preview unavailable for this context
     */
    public static function sample(array $context): ?static;
}
