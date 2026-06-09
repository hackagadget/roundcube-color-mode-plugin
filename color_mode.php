<?php

/**
 * Color Mode.
 *
 * Adds a user preference for skins that advertise light/dark support.
 */
class color_mode extends rcube_plugin
{
    public $task = 'mail|settings|addressbook|login|utils';

    private $rc;
    private $dark_mode_support;

    public function init()
    {
        $this->rc = rcmail::get_instance();
        $this->dark_mode_support = (bool) $this->rc->config->get('dark_mode_support');

        if ($this->rc->task == 'settings') {
            $this->add_hook('preferences_list', [$this, 'preferences_list']);
            $this->add_hook('preferences_save', [$this, 'preferences_save']);
        }

        if ($this->rc->output->type == 'html') {
            $this->rc->output->set_env('color_mode', $this->rc->config->get('color_mode', 'auto'));
            $this->rc->output->set_env('dark_mode_support', $this->dark_mode_support);
            $this->rc->output->set_env('color_mode_cookie_secure', (bool) $this->rc->config->get('cookie_secure', false));

            if ($this->dark_mode_support) {
                $this->include_script('color_mode.js');
            }
        }
    }

    /**
     * Adds the color mode setting to Settings > Preferences > User Interface.
     */
    public function preferences_list($args)
    {
        if ($args['section'] != 'general' || !$this->skin_supports_color_mode()) {
            return $args;
        }

        $dont_override = (array) $this->rc->config->get('dont_override', []);
        if (in_array('color_mode', $dont_override)) {
            return $args;
        }

        $this->add_texts('localization/');

        $field_id = 'rcmfd_color_mode';
        $select = new html_select([
            'name' => '_color_mode',
            'id' => $field_id,
            'class' => 'custom-select',
        ]);

        $select->add($this->gettext('light'), 'light');
        $select->add($this->gettext('dark'), 'dark');
        $select->add($this->gettext('auto'), 'auto');

        $value = $this->rc->config->get('color_mode', 'auto');

        if (!isset($args['blocks']['skin']) || !is_array($args['blocks']['skin'])) {
            $args['blocks']['skin'] = [
                'name' => $this->rc->gettext('skin'),
            ];
        }

        if (!isset($args['blocks']['skin']['options']) || !is_array($args['blocks']['skin']['options'])) {
            $args['blocks']['skin']['options'] = [];
        }

        $args['blocks']['skin']['options']['color_mode'] = [
            'title' => html::label($field_id, rcube::Q($this->gettext('color_mode'))),
            'content' => $select->show($value),
        ];

        return $args;
    }

    /**
     * Saves the color mode preference.
     */
    public function preferences_save($args)
    {
        if ($args['section'] != 'general' || !$this->skin_supports_color_mode()) {
            return $args;
        }

        $dont_override = (array) $this->rc->config->get('dont_override', []);
        if (in_array('color_mode', $dont_override)) {
            return $args;
        }

        $value = rcube_utils::get_input_string('_color_mode', rcube_utils::INPUT_POST);

        if (in_array($value, ['light', 'dark', 'auto'])) {
            $args['prefs']['color_mode'] = $value;
        }

        return $args;
    }

    /**
     * Checks whether the active skin declares light/dark support.
     */
    private function skin_supports_color_mode()
    {
        return $this->dark_mode_support;
    }

}
