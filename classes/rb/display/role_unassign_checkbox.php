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
/**
 * Display function class for role assignment item checkbox
 *
 * @package    local_rolereport
 * @copyright  2025 Catalyst IT Ltd
 * @author     Noémie Ariste <noemie.ariste@catalyst.net.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_rolereport\rb\display;
use totara_reportbuilder\rb\display\base;

/**
 * Generate role assignment item checkbox
 */
class role_unassign_checkbox extends base {

    public static function display($value, $format, \stdClass $row, \rb_column $column, \reportbuilder $report) {
        return \html_writer::checkbox(
            'local_rolereport_items['.$value.']',
            $value,
            false,
            '',
            array('id' => 'local_rolereport', 'class' => "selectbox"));
    }

    public static function is_graphable(\rb_column $column, \rb_column_option $option, \reportbuilder $report) {
        return false;
    }
}
