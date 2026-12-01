( function( $ ) {
'use strict';
    jQuery( document ).ready( function() {
        jQuery(document).on('submit', '.wpmajesty_edit_profile', function( e ) {
            e.preventDefault();
            var obj = jQuery(this);
            jQuery('.wpmajesty_loading').css('display', 'inline-block');
            var data = new FormData(this);
            data.append('action', 'wpmajesty_edit_profile');
			data.append('nonce', wpmajesty_booking_frontend.nonce);
            $.ajax({
                url         : wpmajesty_booking_frontend.ajaxurl,
                type        : 'post',
                dataType    : "html",
                data        : data,
                processData : false,
                contentType : false,
                success     : function ( response, status ) {
                    response = JSON.parse(response);
                    if ( response.success ) {
                        obj.closest('form').find('.wpmajesty_update_success').html(response.data);
                        location.reload();
                    } else {
                        obj.closest('form').find('.wpmajesty_update_success').html(response.data);
                    }
                    obj.closest('form').find('.wpmajesty_loading').hide();
                },
                error : function( response, desc, err ) {}
            });
        });
		jQuery(document).on('click', '.wpmajesty_cancel_appointment', function() {
			var obj = jQuery(this);
			obj.closest('td').find('.wpmajesty_loading').css('display', 'inline-block');
			var data = {
				action: 'wpmajesty_delete_appointment',
				appointmentIds: jQuery(this).attr('data-id'),
				nonce: wpmajesty_booking_frontend.nonce,
			};
			jQuery.post(wpmajesty_booking_frontend.ajaxurl, data, function( resp ) {
				obj.closest('td').find('.wpmajesty_loading').hide();
				if ( resp.success ) {
					location.reload();
				}
			});
		});
		 jQuery(document).on('change', '#wpmajesty_file', function( e ) {
			 var image = document.getElementById('wpmajesty_file');
			 image.src = URL.createObjectURL(event.target.files[0]);
			 jQuery('.wpmajesty_custom_avatar img').attr('src', image.src);
        });
    });
})(jQuery);