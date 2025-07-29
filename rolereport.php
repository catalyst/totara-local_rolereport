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

require_once(dirname(dirname(dirname(__FILE__))).'/config.php');
require_once($CFG->dirroot.'/totara/reportbuilder/lib.php');

// Initialise jquery requirements.
require_once($CFG->dirroot.'/totara/core/js/lib/setup.php');

require_login();

$context = context_system::instance();
require_capability('moodle/role:assign', $context);

$sid = optional_param('sid', '0', PARAM_INT);
$format = optional_param('format', '',PARAM_TEXT); //export format
$debug = optional_param('debug', 0, PARAM_INT);

$PAGE->set_context($context);
$PAGE->set_url('/local/rolereport/rolereport.php');
$PAGE->set_pagelayout('noblocks');

$strheading = get_string('manageroleassignments', 'local_rolereport');

$rb_config = new rb_config();
$rb_config->set_sid($sid)
    ->set_nocache(false);

if (!$report = reportbuilder::create_embedded('local_rolereport_roleassignment')) {
    print_error('error:couldnotgenerateembeddedreport', 'totara_reportbuilder');
}

if ($debug) {
    $report->debug($debug);
}

$logurl = $PAGE->url->out_as_local_url();
if ($format!='') {
    $report->export_data($format);
    exit;
}

\totara_reportbuilder\event\report_viewed::create_from_report($report)->trigger();

$report->include_js();

$jsmodule = array(
    'name' => 'local_rolereport_deleterole',
    'fullpath' => '/local/rolereport/deleterole.js',
    'requires' => array('json')
);
$PAGE->requires->strings_for_js(array('all', 'none'), 'moodle');
$PAGE->requires->js_init_call('M.local_rolereport_deleterole.init', array(), false, $jsmodule);

///
/// Display the page
///
$PAGE->navbar->add($strheading);

$PAGE->set_title($strheading);
$PAGE->set_button($report->edit_button());
$PAGE->set_heading($strheading);

$output = $PAGE->get_renderer('totara_reportbuilder');

echo $output->header();
echo $output->heading($strheading, 1);

$countfiltered = $report->get_filtered_count();
$countall = 0;
if($report->can_display_total_count()) {
    $countall = $report->get_full_count();
}

// Display heading including filtering stats.
if ($countfiltered == $countall) {
    echo $output->heading(get_string('recordsall', 'local_rolereport', $countall));
} else {
    $a = new stdClass();
    $a->countfiltered = $countfiltered;
    $a->countall = $countall;
    echo $output->heading(get_string('recordsshown', 'local_rolereport', $a));
}

echo $output->print_description($report->description, $report->_id);

$report->display_search();
$report->display_sidebar_search();


echo html_writer::start_tag('form', array('id' => 'local_rolereport_roleassignment_frm', 'name' => 'local_rolereport_roleassignment_frm',
        'action' => new moodle_url('/local/rolereport/deleterole.php'),  'method' => 'post'));
$report->display_table();
if ($countfiltered > 0) {
    $out = $output->box_start('generalbox', 'local_rolereport_roleassignment_actions');
    $out .= html_writer::empty_tag('input', array('type' => 'hidden', 'name' => 'returnto', 'value' => $FULLME));
    $out .= html_writer::start_tag('center');
    $tab = new html_table();
    $tab->align = array('left', 'left');
    $tab->size = array('80%');
    $tab->attributes = array('class', 'fullwidth');
    $deletelink = html_writer::empty_tag('input', array('type' => 'submit', 'name' => 'delete', 'id' => 'rolereport-queue-delete',
            'disabled' => 'true', 'value' => get_string('delete'), 'style' => 'display:none;')) .
            html_writer::tag('noscript', get_string('noscript', 'local_rolereport'));
    $tab->data[]  = new html_table_row(array(get_string('withselected', 'local_rolereport'), $deletelink));
    $out .= html_writer::table($tab);
    $out .= html_writer::end_tag('center');
    $out .= $output->box_end();
    print $out;
}
print html_writer::end_tag('form');

// Export button.
$output->export_select($report, $sid);

echo $output->footer();
