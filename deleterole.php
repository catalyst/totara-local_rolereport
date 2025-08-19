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

require_once(__DIR__ . '/../../config.php');

$context = context_system::instance();

require_login();
require_capability('moodle/role:assign', $context);

// Get params
$ids = required_param_array('local_rolereport_items', PARAM_INT); //ID
if (empty($ids)) {
    print_error('error:noitemsselected', 'local_rolereport');
}
$confirm = optional_param('confirm', '', PARAM_INT); // Delete confirmation hash

$PAGE->set_context($context);
$PAGE->set_url('/local/rolereport/deleterole.php');
$PAGE->navbar->add(get_string('manageroleassignments', 'local_rolereport'), new moodle_url('/local/rolereport/rolereport.php'));

$returnurl = $CFG->wwwroot.'/local/rolereport/rolereport.php';

$confirmurl = $PAGE->url;
foreach ($ids as $id) {
    $confirmurl->params(array("local_rolereport_items[{$id}]" => $id));
}

if ($confirm == 1) {
    require_sesskey();

    foreach ($ids as $id) {
        if (!$ra = $DB->get_record('role_assignments', array('id' => $id))) {
            print_error('error:invalidroleid', 'local_rolereport');
        }
        role_unassign($ra->roleid, $ra->userid, $ra->contextid);
    }
    \core\notification::success(get_string('deletedrole', 'local_rolereport'));
    redirect($returnurl);
}
/// Display page
$PAGE->set_title(get_string('unassignrole', 'local_rolereport'));
$PAGE->set_heading($SITE->fullname);
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('unassignrole', 'local_rolereport'));
if (!$confirm) {
    $confirmurl->params(array('confirm' => 1, 'sesskey' => sesskey()));
    echo $OUTPUT->confirm(get_string('confirmunassign', 'local_rolereport'), $confirmurl, $returnurl);

    echo $OUTPUT->footer();
    exit;
}
