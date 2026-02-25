jQuery(document).ready(function() {


    jQuery('button[data-loading-text]')
            .on('click', function() {
                var btn = jQuery(this);
                btn.button('loading');
                setTimeout(function() {
                    btn.button('reset');
                }, 3000);
            });


    jQuery('#contactform').submit(function() {

        var action = jQuery(this).attr('action');

        jQuery("#message").slideUp(750, function() {
            jQuery('#message').hide();
            jQuery.post(action, {
                name: jQuery('#name').val(),
                email: jQuery('#email').val(),
                subject: jQuery('#subject').val(),
                msg: jQuery('#msg').val(),
            },
                    function(data) {
                        document.getElementById('message').innerHTML = data;
                        jQuery('#message').slideDown('slow');
                        jQuery('#submit').removeAttr('disabled');
                        if (data.match('success') != null)
                            jQuery('#contactform').slideUp('slow');

                    }
            );

        });

        return false;

    });
   
    jQuery('#register').submit(function() {

        var action = jQuery(this).attr('action');

        jQuery("#message").slideUp(750, function() {
            jQuery('#message').hide();
            jQuery.post(action, {
                name: jQuery('#name').val(),
                email: jQuery('#email').val(),
                number: jQuery('#number').val(),
            },
                    function(data) {
                        document.getElementById('message').innerHTML = data;
                        jQuery('#message').slideDown('slow');
                        jQuery('#submit').removeAttr('disabled');
                        if (data.match('success') != null)
                            jQuery('#register').slideUp('slow');

                    }
            );

        });

        return false;

    });

});