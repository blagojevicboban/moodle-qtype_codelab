<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace qtype_codelab\local;

/**
 * Tests of how an answer was written: the snapshots of the steps, joined for the timeline.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\history
 */
final class history_test extends \advanced_testcase {
    /**
     * A step of a question attempt with its data.
     *
     * @param array $data
     * @return \question_attempt_step
     */
    private static function step(array $data): \question_attempt_step {
        return new \question_attempt_step($data);
    }

    public function test_clean_keeps_only_valid_snapshots(): void {
        $json = json_encode([
            ['t' => 10, 'd' => [0, 1, ['int x;']], 'ev' => ''],
            ['t' => 'x', 'd' => null, 'ev' => 'run'],
            ['t' => 11, 'd' => [0, -1, ['a']], 'ev' => ''],
            ['t' => 12, 'd' => [0, 0, [5]], 'ev' => ''],
            ['t' => 13, 'd' => null, 'ev' => 'hack'],
            ['t' => 14, 'd' => [1, 0, ['y']], 'ev' => 'paste', 'n' => 80],
        ]);
        $clean = history::clean($json);
        $this->assertCount(3, $clean);
        $this->assertSame('', $clean[1]['ev'], 'an unknown event is no event');
        $this->assertSame(80, $clean[2]['n']);
        $this->assertSame([], history::clean('not json'));
        $this->assertSame([], history::clean(null));
        $many = json_encode(array_fill(0, 500, ['t' => 1, 'd' => null, 'ev' => 'run']));
        $this->assertCount(history::MAX_SNAPSHOTS, history::clean($many));
    }

    public function test_snapshots_joined_across_steps(): void {
        // Step 1: from the template; step 2: the page opened again with the answer of step 1.
        $steps = [
            self::step([]),
            self::step(['answer' => "int x = 1;\nint y;", 'history' => json_encode([
                ['t' => 100, 'd' => [0, 1, ['int x = 1;']], 'ev' => ''],
                ['t' => 130, 'd' => [1, 0, ['int y;']], 'ev' => 'run'],
            ])]),
            self::step(['answer' => "int x = 1;\nint y = 2;", 'history' => json_encode([
                ['t' => 500, 'd' => [1, 1, ['int y = 2;']], 'ev' => 'check'],
            ])]),
        ];
        $snaps = history::snapshots($steps, "int x;\r\n");
        $this->assertSame(
            ["int x = 1;\n", "int x = 1;\nint y;\n", "int x = 1;\nint y = 2;"],
            array_column($snaps, 'text')
        );
        $this->assertSame(['', 'run', 'check'], array_column($snaps, 'ev'));
        $stats = history::stats($snaps, "int x = 1;\nint y = 2;");
        $this->assertSame(['runs' => 1, 'tests' => 0, 'checks' => 1, 'minutes' => 7, 'pastes' => 0, 'pasted' => 0,
            'fixes' => 0], $stats);
    }

    public function test_pasted_share_and_the_setting(): void {
        $this->resetAfterTest();
        $snaps = [['t' => 1, 'ev' => 'paste', 'n' => 40, 'text' => ''], ['t' => 61, 'ev' => '', 'n' => 0, 'text' => '']];
        $this->assertSame(80, history::stats($snaps, str_repeat('x', 50))['pasted']);
        $this->assertSame(100, history::stats([['t' => 1, 'ev' => 'paste', 'n' => 999, 'text' => '']], 'x')['pasted']);
        $this->assertTrue(history::enabled(true));
        $this->assertFalse(history::enabled(false));
        set_config('history', '0', 'qtype_codelab');
        $this->assertFalse(history::enabled(true));
    }
}
