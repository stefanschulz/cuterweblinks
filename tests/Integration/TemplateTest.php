<?php

/**
 * @package    TheLoom.Module.CuterWeblinks
 *
 * @copyright  Copyright (C) 2026 The Loom / Stefan Schulz. All rights reserved.
 * @license    GNU General Public License version 3 or later; see LICENSE.txt
 * @link       https://www.the-loom.de
 */

namespace TheLoom\Module\CuterWeblinks\Tests\Integration;

use Joomla\CMS\Factory;
use Joomla\Registry\Registry;
use PHPUnit\Framework\TestCase;

/**
 * tmpl/default.php rendered with hand-made link objects: what ends up in the markup.
 *
 * Needs Joomla (Registry, Text) and so runs with the Integration suite; it touches no database.
 */
class TemplateTest extends TestCase
{
    protected function setUp(): void
    {
        if (!\defined('JPATH_BASE') || !class_exists(Factory::class)) {
            $this->markTestSkipped('Needs the Joomla install of the test stack - run .docker/test.sh.');
        }
    }

    /**
     * @param array<string, mixed> $params
     */
    private function render(array $params): string
    {
        $links = [
            (object) ['id' => 1, 'title' => 'One', 'reference' => '/go/1', 'imageUrl' => null],
            (object) ['id' => 2, 'title' => 'Two', 'reference' => '/go/2', 'imageUrl' => null],
        ];
        $params = new Registry($params);

        ob_start();
        include __DIR__ . '/../../tmpl/default.php';

        return (string) ob_get_clean();
    }

    /**
     * @return string[] the opening <a ...> tags of the rendered links
     */
    private function anchors(string $html): array
    {
        preg_match_all('/<a class="cuterweblink"[^>]*>/', $html, $matches);

        return $matches[0];
    }

    public function testLinksOpeningInANewWindowCarryNoopenerAndNoreferrer(): void
    {
        $anchors = $this->anchors($this->render(['target' => 1]));

        $this->assertCount(2, $anchors);

        foreach ($anchors as $anchor) {
            $this->assertStringContainsString('target="_blank"', $anchor);
            $this->assertStringContainsString('rel="noopener noreferrer"', $anchor);
        }
    }

    public function testLinksInTheSameWindowGetNoRel(): void
    {
        // noreferrer on a plain same-window link would only throw the referrer away for nothing
        foreach ($this->anchors($this->render(['target' => 0])) as $anchor) {
            $this->assertStringContainsString('target="_top"', $anchor);
            $this->assertStringNotContainsString('rel=', $anchor);
        }

        // target is unset on modules saved before the option existed: same default
        foreach ($this->anchors($this->render([])) as $anchor) {
            $this->assertStringContainsString('target="_top"', $anchor);
            $this->assertStringNotContainsString('rel=', $anchor);
        }
    }
}
