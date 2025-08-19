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
 * @package    local_rolereport
 * @copyright  2025 Catalyst IT Ltd
 * @author     Noémie Ariste <noemie.ariste@catalyst.net.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

global $CFG;
require_once($CFG->dirroot.'/totara/reportbuilder/classes/rb/content/base.php');

class rb_local_rolereport_roleassignment_embedded extends rb_base_embedded {

    public $url, $source, $fullname, $filters, $columns;
    public $contentmode, $contentsettings, $embeddedparams;
    public $hidden, $accessmode, $accesssettings, $shortname;
    public $defaultsortcolumn, $defaultsortorder;

    public function __construct($data) {
        $url = new moodle_url('/local/rolereport/rolereport.php', $data);
        $this->url = $url->out_as_local_url();
        $this->source = 'roleassignment';
        $this->defaultsortcolumn = 'name';
        $this->shortname = 'local_rolereport_roleassignment';
        $this->fullname = get_string('manageroleassignments', 'local_rolereport');
        $this->columns = [
            [
                'type' => 'role',
                'value' => 'name',
                'heading' => get_string('rolename', 'rb_source_roleassignment'),
            ],
            [
                'type' => 'role',
                'value' => 'description',
                'heading' => get_string('roledescription', 'rb_source_roleassignment'),
            ],
            [
                'type' => 'context',
                'value' => 'url',
                'heading' => get_string('contexturl', 'rb_source_roleassignment'),
            ],
            [
                'type' => 'context',
                'value' => 'level',
                'heading' => get_string('contextlevel', 'rb_source_roleassignment'),
            ],
            [
                'type' => 'user',
                'value' => 'namelink',
                'heading' => get_string('name', 'rb_source_user'),
            ],
            [
                'type' => 'roleassignment',
                'value' => 'timemodified',
                'heading' => get_string('roleassignmenttimemodified', 'rb_source_roleassignment'),
            ],
            [
                'type' => 'course',
                'value' => 'shortname',
                'heading' => get_string('courseshortname', 'totara_reportbuilder'),
            ],
            [
                'type' => 'roleassignment',
                'value' => 'checkbox',
                'heading' => get_string('select', 'rb_source_roleassignment'),
            ],
        ];

        // no filters
        $this->filters = [
            [
                'type' => 'role',
                'value' => 'shortname',
            ],
            [
                'type' => 'role',
                'value' => 'archetype',
            ],
            [
                'type' => 'context',
                'value' => 'level',
            ],
            [
                'type' => 'user',
                'value' => 'fullname',
            ],
            [
                'type' => 'roleassignment',
                'value' => 'timemodified',
               'advanced' => 1,
            ],
            [
                'type' => 'course_category',
                'value' => 'path',
            ],
        ];

        parent::__construct();
    }

    /**
     * Check if the user is capable of accessing this report.
     * We use $reportfor instead of $USER->id and $report->get_param_value() instead of getting params
     * some other way so that the embedded report will be compatible with the scheduler (in the future).
     *
     * @param int $reportfor userid of the user that this report is being generated for
     * @param reportbuilder $report the report object - can use get_param_value to get params
     * @return boolean true if the user can access this report
     */
    public function is_capable($reportfor, $report) {
        return true;
    }
}
