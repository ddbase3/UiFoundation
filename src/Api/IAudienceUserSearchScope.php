<?php declare(strict_types=1);

namespace Base3\UiFoundation\Api;

use Base3\CoreFoundation\Api\IBase;

/** Discoverable additional audience search authorization scope. */
interface IAudienceUserSearchScope extends IBase {
	/** @return string Exact feature required for this scope; no side effects. */
	public function getFeature(): string;
	/** @return string Session key of the editor CSRF token; no side effects. */
	public function getCsrfKey(): string;
}
