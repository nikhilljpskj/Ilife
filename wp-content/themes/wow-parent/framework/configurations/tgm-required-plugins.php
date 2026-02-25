<?php {
    require_once( XS_FRAMEWORK . '/components/tgm-activation/class-tgm-plugin-activation.php' );

    /** @internal */
    function _action_theme_register_required_plugins() {
        tgmpa(array(
            array(
                'name' => 'Unyson',
                'slug' => 'unyson',
                'required' => true,
            ),
        ));
    }

    add_action('tgmpa_register', '_action_theme_register_required_plugins');
}