( function( $ ) {
'use strict';
    jQuery( document ).ready( function() {
        jQuery(document).on('submit', '.be_edit_profile', function( e ) {
            e.preventDefault();
            var obj = jQuery(this);
            jQuery('.be_loading').css('display', 'inline-block');
            var data = new FormData(this);
            data.append('action', 'be_edit_profile');
			data.append('nonce', booking_frontend.nonce);
            $.ajax({
                url         : booking_frontend.ajaxurl,
                type        : 'post',
                dataType    : "html",
                data        : data,
                processData : false,
                contentType : false,
                success     : function ( response, status ) {
                    response = JSON.parse(response);
                    console.log(response);
                    if ( response.success ) {
                        obj.closest('form').find('.be_update_success').html(response.data);
                        location.reload();
                    } else {
                        obj.closest('form').find('.be_update_success').html(response.data);
                    }
                    obj.closest('form').find('.be_loading').hide();
                },
                error : function( response, desc, err ) {}
            });
        });
		jQuery(document).on('click', '.be_cancel_appointment', function() {
			var obj = jQuery(this);
			obj.closest('td').find('.be_loading').css('display', 'inline-block');
			var data = {
				action: 'be_delete_appointment',
				appointmentIds: jQuery(this).attr('data-id'),
				nonce: booking_frontend.nonce,
			};
			jQuery.post(booking_frontend.ajaxurl, data, function( resp ) {
				obj.closest('td').find('.be_loading').hide();
				if ( resp.success ) {
					location.reload();
				}
			});
		});
		 jQuery(document).on('change', '#be_file', function( e ) {
			 var image = document.getElementById('be_file');
			 image.src = URL.createObjectURL(event.target.files[0]);
			 jQuery('.be_custom_avatar img').attr('src', image.src);
        });
    });
})(jQuery);