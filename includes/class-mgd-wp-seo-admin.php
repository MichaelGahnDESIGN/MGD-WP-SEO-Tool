<?php
/**
 * Admin-Seite unter MGD Tools: erklärt den Shortcode, speichert nichts.
 */

defined( 'ABSPATH' ) || exit;

final class MGD_WP_SEO_Admin {

	// Shortcode Texte
	public const SHORTCODE     = '[mgd_wp_seo_tool]';
	public const SHORTCODE_URL = '[mgd_wp_seo_tool url="https://deine-seite.de/"]';

	/**
	 * Inhalt der Seite (Rahmen + Kopf kommen vom Kit, frame => true).
	 */
	public function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo $this->html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- html() escaped alles selbst
	}

	/**
	 * Fertiges HTML, ohne WordPress-Ausgabe (für Tests).
	 */
	public function html(): string {
		$out  = '<style>' . $this->css() . '</style>';
		$out .= $this->section( 'so', 'So benutzt du das Tool', $this->steps() );
		$out .= $this->section( 'code', 'Dein Shortcode', $this->codes() );
		$out .= $this->section( 'info', 'Gut zu wissen', $this->notes() );

		return $out;
	}

	private function section( string $id, string $title, string $body ): string {
		$hid = 'mgd-seo-h-' . $id;

		return '<section class="mgd-kit-section mgd-seo-admin" aria-labelledby="' . esc_attr( $hid ) . '"><h2 id="' . esc_attr( $hid ) . '">' . esc_html( $title ) . '</h2>' . $body . '</section>';
	}

	private function steps(): string {
		$items = array(
			'Lege eine Seite an oder öffne eine bestehende (Seiten, dann Neu hinzufügen).',
			'Füge einen Shortcode-Block ein (im Block-Editor) oder ein Text-Modul (in Divi).',
			'Kopiere den Shortcode von unten und füge ihn dort ein.',
			'Seite speichern und ansehen. Fertig, das SEO-Tool erscheint auf der Seite.',
		);
		$html = '<ol>';
		foreach ( $items as $item ) {
			$html .= '<li>' . esc_html( $item ) . '</li>';
		}

		return $html . '</ol>';
	}

	private function codes(): string {
		return '<p>Einfach so (prüft deine Startseite):</p>'
			. $this->field( 'mgd-seo-code-1', self::SHORTCODE )
			. '<p>Mit einer anderen Adresse als Vorgabe:</p>'
			. $this->field( 'mgd-seo-code-2', self::SHORTCODE_URL )
			. '<p class="description">Ins Feld klicken, dann alles markieren und kopieren.</p>';
	}

	private function field( string $id, string $value ): string {
		return '<p><input type="text" id="' . esc_attr( $id ) . '" class="mgd-seo-code" readonly value="' . esc_attr( $value ) . '" onclick="this.select()" aria-label="Shortcode"></p>';
	}

	private function notes(): string {
		$items = array(
			'Das Tool hat keine Einstellungen. Es muss nichts gespeichert werden.',
			'Deine Entwürfe bleiben im Browser auf deinem Gerät. Auf dem Server wird nichts gespeichert.',
			'Wenn du eine Adresse prüfen lässt, lädt der Server diese eine Seite kurz ab, um Titel und Vorschau zu lesen.',
		);
		$html = '<ul class="mgd-seo-list">';
		foreach ( $items as $item ) {
			$html .= '<li>' . esc_html( $item ) . '</li>';
		}

		return $html . '</ul>';
	}

	private function css(): string {
		// Farben kommen aus dem Kit (hell + dunkel), hier nur Layout
		return '.mgd-seo-admin ol,.mgd-seo-admin .mgd-seo-list{margin:0 0 8px 20px;padding:0}'
			. '.mgd-seo-admin .mgd-seo-list{list-style:disc}'
			. '.mgd-seo-admin li{font-size:15px;line-height:1.5;margin:0 0 6px;color:var(--mgd-text)}'
			. '.mgd-seo-admin input.mgd-seo-code{width:100%;max-width:640px;min-height:44px;font-family:ui-monospace,Menlo,Consolas,monospace;font-size:14px}';
	}
}
