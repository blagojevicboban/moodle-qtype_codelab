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

use tiny_codelab\local\runner_client;

/**
 * Runs of the CodeLab runner with options that grading does not use: safe mode and the warnings of the compiler.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class quality_client extends runner_client {
    /**
     * Send a program with more options.
     *
     * @param array $options sanitize or warnings
     * @param string $lang c or cpp
     * @param string $code
     * @param string $stdin
     * @param array $files
     * @param string $compiler
     * @param string $std
     * @param array $args
     * @return array the answer of the runner, with status 'error' when there is none
     */
    public function ask(
        array $options,
        string $lang,
        string $code,
        string $stdin = '',
        array $files = [],
        string $compiler = '',
        string $std = '',
        array $args = []
    ): array {
        if (!$this->is_configured()) {
            return ['status' => 'notconfigured'];
        }
        ['url' => $url, 'body' => $body] = $this->request($lang, $code, $stdin, $files, $compiler, $std, args: $args);
        $body = json_encode($options + json_decode($body, true));
        $sent = $this->post_run($url, $body, true);
        if (($sent['data']['status'] ?? '') === 'busy') {
            sleep(self::BUSY_PAUSE);
            $sent = $this->post_run($url, $body, true);
        }
        return is_array($sent['data']) && isset($sent['data']['status']) ? $sent['data'] : ['status' => 'error'];
    }
}
