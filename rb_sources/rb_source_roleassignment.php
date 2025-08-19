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
 * Report source showing role assignments and contexts
 *
 *
 *
 * @package    rb_source_roleassignment
 * @copyright  2025 Catalyst IT LTD
 * @author     Francis Devine <francis@catalyst.net.nz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
use core\entity\user;
class rb_source_roleassignment extends rb_base_source {
    use \core_course\rb\source\report_trait;

    protected $roleselectchoices = null;
    protected $archetypeselectchoices = null;
    protected $levelselectoptions = null;

    public function __construct() {
        // Set up some required select dropdowns for filters.
        global $DB;
        $this->roleselectchoices = [];
        $roles = $DB->get_records('role');
        foreach ($roles as $role) {
            $this->roleselectchoices[$role->shortname] = role_get_name($role);
        }

        $this->archetypeselectchoices = [];
        $archetypes = get_role_archetypes();
        foreach ($archetypes as $archetype) {
            $this->archetypeselectchoices[$archetype] = get_string("archetype{$archetype}", 'core_role');
        }
        $this->levelselectoptions = [];
        $levels = context_helper::get_all_levels();
        foreach ($levels as $levelint => $levelclass) {
            $this->levelselectoptions[$levelint] = $levelclass::get_level_name();
        }

        $this->base = '{role_assignments}';
        $this->joinlist = $this->define_joinlist();
        $this->columnoptions = $this->define_columnoptions();
        $this->filteroptions = $this->define_filteroptions();
        $this->contentoptions = $this->define_contentoptions();
        $this->paramoptions = $this->define_paramoptions();
        $this->defaultcolumns = $this->define_defaultcolumns();
        $this->defaultfilters = $this->define_defaultfilters();
        $this->requiredcolumns = $this->define_requiredcolumns();
        $this->sourcetitle = get_string('sourcetitle', 'rb_source_roleassignment');
        $this->sourcelabel = get_string('sourcelabel', 'rb_source_roleassignment');
        $this->sourcesummary = get_string('sourcesummary', 'rb_source_roleassignment');
        $this->usedcomponents[] = 'local_rolereport';

        parent::__construct();
    }

    /**
     * Global report restrictions are not yet implemented for this source.
     * @return boolean
     */
    public function global_restrictions_supported() {
        return false;
    }


    //
    //
    // Methods for defining contents of source
    //
    //

    protected function define_joinlist() {
        global $CFG;

        $joinlist = array(
            new rb_join(
                'role',
                'INNER',
                '{role}',
                'base.roleid = role.id',
                REPORT_BUILDER_RELATION_MANY_TO_MANY
            ),
            new rb_join(
                'context',
                'INNER',
                '{context}',
                'base.contextid = context.id',
                REPORT_BUILDER_RELATION_MANY_TO_MANY
            ),
            new rb_join(
                'course',
                'LEFT',
                '{course}',
                "(course.id = context.instanceid AND context.contextlevel = ". CONTEXT_COURSE . ")",
                REPORT_BUILDER_RELATION_MANY_TO_ONE,
                'context'
            ),
            new rb_join(
                'course_category',
                'Left',
                '{course_categories}',
                "(course_category.id = context.instanceid AND context.contextlevel = ". CONTEXT_COURSECAT . ") OR course.category = course_category.id",
                REPORT_BUILDER_RELATION_MANY_TO_ONE,
                ['context', 'course']
            ),
        );

        // Include some standard joins.
        $this->add_core_user_tables($joinlist, 'base', 'userid');

        return $joinlist;
    }

    protected function define_columnoptions() {
        $columnoptions = array(
            new rb_column_option(
                'roleassignment',
                'itemid',
                get_string('roleassignmentid', 'rb_source_roleassignment'),
                'base.id',
                array(
                    'dbdatatype' => 'integer',
                    'displayfunc' => 'format_string',
                )
            ),
            new rb_column_option(
                'roleassignment',
                'timemodified',
                get_string('roleassignmenttimemodified', 'rb_source_roleassignment'),
                'base.timemodified',
                [
                    'dbdatatype' => 'timestamp',
                    'displayfunc' => 'nice_date',
                ]
            ),
            new rb_column_option(
                'roleassignment',
                'plugin',
                get_string('roleassignmentinstance', 'rb_source_roleassignment'),
                'base.component',
                [
                    'dbdtatype' => 'text',
                    'displayfunc' => 'format_string',
                ]
            ),
            new rb_column_option(
                'role',
                'name',
                get_string('rolename', 'rb_source_roleassignment'),
                'role.id',
                [
                    'dbdatatype' => 'text',
                    'displayfunc' => 'rolename',
                    'joins' => 'role',
                    'extrafields' => array(
                        'id' => 'role.id',
                        'contextid' => 'base.contextid',
                        'shortname' => 'role.shortname',
                        'name' => 'role.name',
                        'sortorder' => 'role.sortorder',
                        'archetype' => 'role.archetype',
                    )
                ]
            ),
            new rb_column_option(
                'role',
                'shortname',
                get_string('roleshortname', 'rb_source_roleassignment'),
                'role.shortname',
                [
                    'dbdatatype' => 'text',
                    'displayfunc' => 'format_string',
                    'joins' => 'role',
                ]
            ),
            new rb_column_option(
                'role',
                'description',
                get_string('roledescription', 'rb_source_roleassignment'),
                'role.description',
                [
                    'dbdatatype' => 'text',
                    'displayfunc' => 'format_string',
                    'joins' => 'role',
                ]
            ),
            new rb_column_option(
                'role',
                'archetype',
                get_string('rolearchetype', 'rb_source_roleassignment'),
                'role.archetype',
                [
                    'dbdatatype' => 'text',
                    'displayfunc' => 'rolearchetype',
                    'joins' => 'role',
                ]
            ),
            new rb_column_option(
                'context',
                'name',
                get_string('contextname', 'rb_source_roleassignment'),
                'context.id',
                [
                    'dbdatatype' => 'int',
                    'displayfunc' => 'contextname',
                    'joins' => 'context',
                ]
            ),
            new rb_column_option(
                'context',
                'url',
                get_string('contexturl', 'rb_source_roleassignment'),
                'context.id',
                [
                    'dbdatatype' => 'int',
                    'displayfunc' => 'contexturl',
                    'joins' => 'context',
                ]
            ),
            new rb_column_option(
                'context',
                'level',
                get_string('contextlevel', 'rb_source_roleassignment'),
                'context.contextlevel',
                [
                    'dbdatatype' => 'int',
                    'displayfunc' => 'contextlevel',
                    'joins' => 'context'
                ]
            ),
            new rb_column_option(
                'context',
                'path',
                get_string('contextpath', 'rb_source_roleassignment'),
                'context.path',
                [
                    'dbdatatype' => 'text',
                    'displayfunc' => 'format_string',
                    'joins' => 'context'
                ]
            ),
            $columnoptions[] = new \rb_column_option(
                'course',
                'shortname',
                get_string('courseshortname', 'totara_reportbuilder'),
                "course.shortname",
                array('joins' => 'course',
                    'dbdatatype' => 'char',
                    'outputformat' => 'text',
                    'displayfunc' => 'format_string')
            ),
            new rb_column_option(
                'roleassignment',
                'checkbox',
                get_string('select', 'rb_source_roleassignment'),
                'base.id',
                [
                    'displayfunc' => 'role_unassign_checkbox',
                    'noexport' => true,
                    'nosort' => true]
            ),
        );
        // Include some standard columns.
        $this->add_core_user_columns($columnoptions);
        $this->add_core_course_category_columns($columnoptions);

        return $columnoptions;
    }

    protected function define_filteroptions() {

        $filteroptions = array(
            new rb_filter_option(
                'role',
                'shortname',
                get_string('rolename', 'rb_source_roleassignment'),
                'select',
                [
                    'selectchoices' => $this->roleselectchoices
                ]
            ),
            new rb_filter_option(
                'role',
                'archetype',
                get_string('rolearchetype', 'rb_source_roleassignment'),
                'select',
                [
                    'selectchoices' => $this->archetypeselectchoices
                ]
            ),
            new rb_filter_option(
                'roleassignment',
                'timemodified',
                get_string('roleassignmenttimemodified', 'rb_source_roleassignment'),
                'date'
            ),
            new rb_filter_option(
                'context',
                'level',
                get_string('contextlevel', 'rb_source_roleassignment'),
                'select',
                [
                    'selectchoices' => $this->levelselectoptions
                ]
            ),
        );


        // Include some standard filters.
        $this->add_core_user_filters($filteroptions);
        $this->add_core_course_category_filters($filteroptions);
        return $filteroptions;
    }

    protected function define_contentoptions() {

        $contentoptions = array();

        $this->add_basic_user_content_options($contentoptions);

        return $contentoptions;
    }

    protected function define_paramoptions() {
        $paramoptions = array();
        return $paramoptions;
    }

    protected function define_defaultcolumns() {
        $defaultcolumns = array(
            array(
                'type' => 'role',
                'value' => 'name',
            ),
            array(
                'type' => 'role',
                'value' => 'description',
            ),
            array(
                'type' => 'context',
                'value' => 'url',
            ),
            array(
                'type' => 'context',
                'value' => 'level',
            ),
            array(
                'type' => 'user',
                'value' => 'namelink',
            ),
            array(
                'type' => 'roleassignment',
                'value' => 'timemodified',
            )
        );
        return $defaultcolumns;
    }

    protected function define_defaultfilters() {
        $defaultfilters = array(
            array(
                'type' => 'role',
                'value' => 'name',
            ),
            array(
                'type' => 'role',
                'value' => 'archetype',
            ),
            array(
                'type' => 'context',
                'value' => 'level',
            ),
            array(
                'type' => 'user',
                'value' => 'fullname',
            ),
            array(
                'type' => 'roleassignment',
                'value' => 'timemodified',
                'advanced' => 1,
            ),
        );

        return $defaultfilters;
    }

    protected function define_requiredcolumns() {
        $requiredcolumns = array(
            /*
            // array of rb_column objects, e.g:
            new rb_column(
                '',         // type
                '',         // value
                '',         // heading
                '',         // field
                array()     // options
            )
            */
        );
        return $requiredcolumns;
    }

    /**
     * Inject column_test data into database.
     *
     * @codeCoverageIgnore
     * @param totara_reportbuilder_column_testcase $testcase
     */
    public function phpunit_column_test_add_data(totara_reportbuilder_column_testcase $testcase) {
        if (!PHPUNIT_TEST) {
            throw new coding_exception('phpunit_column_test_add_data() cannot be used outside of unit tests');
        }
        // Assign the user role to a random user sitewide, so we have a role assignment we can use for report testing
        global $DB;
        $role = $DB->get_record('role', ['shortname' => 'user']);
        $userid =  user::repository()->get()->last()->id;
        role_assign($role->id, $userid, context_system::instance()->id);
    }
}