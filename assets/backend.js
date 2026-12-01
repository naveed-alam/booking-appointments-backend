(function($) {
    "use strict";
    // form script
	function wpmajesty_index() {
		var index = 0;
		jQuery('#wpb-droppable .wpmajesty_configs').each(function(){
			jQuery(this).val(index);
			jQuery(this).closest('.wpb-content-box').find(':input:not(.wpmajesty_configs)').each(function(){
				var name = jQuery(this).attr('data-name');
				if ( jQuery(this).hasClass('wpmajesty_multiple') ) {
					jQuery(this).attr('name', name+'_'+index+'[]').attr('id', name+'_'+index).select2();
				} else if ( jQuery(this).hasClass('wpmajesty_multi_options') ) {
					jQuery(this).attr('name', name+'_'+index+'[]').attr('id', name+'_'+index);
			 	} else {
					jQuery(this).attr('name', name+'_'+index).attr('id', name+'_'+index);
				}
			});
			index++;
		});
	}
	//////////////////
    function wpmajesty_hide_show_fields() {
        if ( jQuery('#wpmajesty_services_appointment_time_types').length > 0 ) {
            jQuery('.wpmajesty_services_weeks').hide();
            jQuery('.wpmajesty_interval_tr').hide();
            jQuery('.wpmajesty_interval_date_tr').hide();
            jQuery('.wpmajesty_interval_custom').hide();
            if ( jQuery('#wpmajesty_services_appointment_time_types:checked').val() == 'custom' ) {
                jQuery('.wpmajesty_services_weeks').show();
                jQuery('.wpmajesty_interval_custom').show();
            } else if ( jQuery('#wpmajesty_services_appointment_time_types:checked').val() == 'interval' ) {
                jQuery('.wpmajesty_interval_tr').show();
                jQuery('.wpmajesty_interval_custom').show();
                jQuery('.wpmajesty_interval_date_tr').show();
            } else if ( jQuery('#wpmajesty_services_appointment_time_types:checked').val() == 'date' ) {
                jQuery('.wpmajesty_interval_date_tr').show();
            }
        }
        if ( jQuery('.wpmajesty_appointment_timing_type').length > 0 ) {
            jQuery('.wpmajesty_appointment_timing_slot').hide();
            if ( jQuery('.wpmajesty_appointment_timing_type').val() != 'date' ) {
                jQuery('.wpmajesty_appointment_timing_slot').show();
            }
        }
    }
	function wpmajesty_reorder_options() {
        var i = 0;
        jQuery('.wpmajesty_field_options p').each(function() {
            if ( i > 0 ) {
                jQuery(this).find('.wpmajesty_actions a.wpmajesty_remove').show();
			}
            jQuery(this).find('.wpmajesty_value input').attr('name','wpmajesty_field_options['+i+'][value]');
            jQuery(this).find('.wpmajesty_label input').attr('name','wpmajesty_field_options['+i+'][label]');
            i++;
        });	
    }
    function wpmajesty_check_if_texthtml() {
        if( jQuery('#wpmajesty_custom_field_type').length > 0 ) {
            if ( jQuery('#wpmajesty_custom_field_type').val() == 'texthtml' ) {
                jQuery('tr.wpmajesty_field_multi_options').hide();
                jQuery('tr.wpmajesty_custom_field_required').hide();
                jQuery('tr.wpmajesty_custom_field_label').hide();
                jQuery('tr.wpmajesty_custom_field_size').hide();
            } else {
                jQuery('tr.wpmajesty_custom_field_required').show();
                jQuery('tr.wpmajesty_custom_field_label').show();
                jQuery('tr.wpmajesty_custom_field_size').show();
            }
        }
    }
    jQuery(document).ready(function() {
        wpmajesty_hide_show_fields();
        jQuery(document).on('click','.wpmajesty_field_options p a.wpmajesty_remove',function( e ) {
            e.preventDefault();
            jQuery(this).closest('p').remove();
            wpmajesty_reorder_options();
        });
        if( jQuery( '.wpmajesty_color_picker' ).length > 0 ) {
            jQuery( '.wpmajesty_color_picker' ).wpColorPicker();
        }
        if ( jQuery('select#wpmajesty_get_time_zone').length > 0 ) {
            jQuery('select#wpmajesty_get_time_zone').select2();
        }
        if ( jQuery('.wpmajesty_choose_services').length > 0 ) {
            jQuery('.wpmajesty_choose_services').select2();
        }
        jQuery(document).on('change', '.wpmajesty_appointment_timing_type', function() {
            wpmajesty_hide_show_fields();
        });
        jQuery(document).on('click', '.wpmajesty_add_slot', function(e) {
            e.preventDefault();
            var clone = jQuery(this).closest('.wpmajesty_slot').clone();
            jQuery(this).closest('.wpmajesty_single_slot').append(clone);
        });
        jQuery(document).on('click', '.wpmajesty_remove_slot', function() {
            if ( jQuery(this).closest('.wpmajesty_single_slot').find('.wpmajesty_slot').length > 1 ) {
                jQuery(this).closest('.wpmajesty_slot').remove();
            }
        });
        jQuery(document).on('change', '#wpmajesty_services_appointment_time_types', function() {
            wpmajesty_hide_show_fields();
        });
        jQuery(document).on('click', '.wpmajesty_remove_date', function() {
            if ( jQuery('.wpmajesty_providers_dates').length > 1 ) {
                jQuery(this).closest('.wpmajesty_providers_dates').remove();
            }
        });
        jQuery(document).on('click', '.wpmajesty_add_date', function() {
            var clone = jQuery('.wpmajesty_providers_dates:last').clone();
            jQuery('.wpmajesty_provider_holidays').append(clone);
        });
// 		form fields
		wpmajesty_check_if_texthtml();
		 jQuery(document).on('click','.wpmajesty_field_options p a.wpmajesty_add',function( e ) {
            e.preventDefault();
            var fields = jQuery(this).closest('p').clone();
            jQuery(this).closest('.wpmajesty_field_options').append(fields);
            wpmajesty_reorder_options();
        });
        jQuery('#wpmajesty_custom_field_type').on('change',function() {
            if ( jQuery(this).val() == 'select' || jQuery(this).val() == 'radio' || jQuery(this).val() == 'checkbox') {
                jQuery('tr.wpmajesty_field_multi_options').show();
            } else {
                jQuery('tr.wpmajesty_field_multi_options').hide();
            }
            if ( jQuery(this).val() == 'texthtml' ) {
                jQuery('tr.wpmajesty_field_multi_options').hide();
                jQuery('tr.wpmajesty_custom_field_required').hide();
                jQuery('tr.wpmajesty_custom_field_label').hide();
                jQuery('tr.wpmajesty_custom_field_size').hide();
            } else {
                jQuery('tr.wpmajesty_custom_field_required').show();
                jQuery('tr.wpmajesty_custom_field_label').show();
                jQuery('tr.wpmajesty_custom_field_size').show();
            }
        });
		jQuery(document).on('click', '.wpmajesty_remove_email_logo', function(e){
			e.preventDefault();
			jQuery('.wpmajesty_email_logo_wrapper').html('');
			jQuery('#wpmajesty_email_logo').val('');
		});
// 		form script
		jQuery(document).on('click', '.endpoint_remove', function() {
			jQuery(this).closest('.wpb-content-box').remove();
			wpmajesty_index();
		});
		jQuery(document).on('click', '#wpb-droppable .endpoint_header', function() {
			jQuery(this).closest('.wpb-content-box').find('.wpb-content').slideToggle();
		});
		var x = null;
		//Make element draggable
		jQuery(".wpmajesty_drag").draggable({
			helper: 'clone',
			cursor: 'move'
		});
		jQuery("#wpb-droppable").droppable({
			accept: '.wpmajesty_drag',
			activeClass: "drop-area",
			drop: function (e, ui) {
				if ($(ui.draggable)[0].id != "") {
					x = ui.helper.clone();
					x.appendTo('#wpb-droppable');
				}
				jQuery("#wpb-droppable").sortable({
					revert: true,
					start: function(event, ui) {
					},
					change: function(event, ui) {
					},
					update: function(event, ui) {
					},
					stop: function(event, ui) {
						wpmajesty_index();
					}
				});
				wpmajesty_index();
				
			}
		});
		jQuery("#wpb-droppable").sortable({
			revert: true,
			start: function(event, ui) {
			},
			change: function(event, ui) {
			},
			update: function(event, ui) {
			},
			stop: function(event, ui) {
				wpmajesty_index();
			}
		});
		jQuery('#post').submit(function(){
			jQuery('.drag-list').find('input[type="hidden"]').attr('name', '');
		});
		jQuery(document).on('click', '.wpmajesty_add_options', function() {
			var clone = jQuery(this).closest('tr').clone();
			jQuery(this).closest('table').append(clone);
		});
		jQuery(document).on('click', '.wpmajesty_remove_options', function() {
			if ( jQuery(this).closest('table').find('tr').length > 2 ) {
				jQuery(this).closest('tr').remove();
			}
		});
		function wpmajesty_toggle_timing_field() {
			if ( jQuery('.wpmajesty_appointment_timing_type').val() !== 'date' ) {
				jQuery('.be-timing-fields').show();
			} else {
				jQuery('.be-timing-fields').hide();
			}
		}
		wpmajesty_toggle_timing_field();
		jQuery(document).on('change', '.wpmajesty_appointment_timing_type', function() {
			wpmajesty_toggle_timing_field();
		});
// 		upload logo
		jQuery(document).on('click', '.wpmajesty_upload_email_logo', function( e ) {
			e.preventDefault();
			var custom_uploader = wp.media({
				button: {
				},
				multiple: false
			}).on('select', function() {
				var img = custom_uploader.state().get('selection').first().toJSON();
				jQuery('.wpmajesty_email_logo_wrapper').html('<img src="'+ img.url +'" class="wpmajesty_view_email_logo">');
				jQuery('#wpmajesty_email_logo').val(img.id);
			}).open();
		});
		jQuery(document).on('click', '.wpmajesty_upload_service_logo', function( e ) {
			e.preventDefault();
			var custom_uploader = wp.media({
				button: {
				},
				multiple: false
			}).on('select', function() {
				var img = custom_uploader.state().get('selection').first().toJSON();
				jQuery('.wpmajesty_service_logo_wrapper').html(`<img src="${img.url}" class="wpmajesty_view_service_logo" width="100" />`);
				jQuery('#wpmajesty_service_logo').val(img.id);
			}).open();
		});
		jQuery(document).on('click', '.wpmajesty_upload_provider_avatar', function( e ) {
			e.preventDefault();
			var custom_uploader = wp.media({
				button: {
				},
				multiple: false
			}).on('select', function() {
				var img = custom_uploader.state().get('selection').first().toJSON();
				jQuery('.wpmajesty_provider_avatar_wrapper').html(`<img src="${img.url}" class="wpmajesty_view_provider_avatar" width="100" />`);
				jQuery('#wpmajesty_provider_avatar').val(img.id);
			}).open();
		});
// 		appointments
		jQuery(document).on('click', '.be-delete-row', function() {
			let obj = jQuery(this);
			let id = jQuery(this).attr('data-appointment_id');
			let data = {
				action : 'wpmajesty_delete_appointment',
				appointmentIds     : id,
				nonce  : wpmajesty_booking_script.ajax_nonce
			};
			jQuery.post(wpmajesty_booking_script.ajaxurl, data, function( resp ) {
				obj.closest('tr').remove();
			});
		});
		jQuery(document).on('click', '.be-bulk-select-appointments', function() {
			let isChecked = jQuery(this).prop('checked');
    		jQuery('.be-choose-appointment').prop('checked', isChecked);
// 			check/uncheck both master checkboxes.
			var isCheck = jQuery(this).prop('checked');
    		jQuery('.be-bulk-select-appointments').prop('checked', isCheck);
		});
		jQuery(document).on('click', '.be-choose-appointment', function() {
			jQuery('.be-bulk-select-appointments').prop('checked', false);
		});
		 jQuery(document).on('submit', '.be-update-appointment', function(e){
			e.preventDefault();
			var $form = jQuery(this);
			var formData = $form.serialize();
			formData += '&action=wpmajesty_update_appointment&nonce=' + wpmajesty_booking_script.ajax_nonce;
			jQuery.post(wpmajesty_booking_script.ajaxurl, formData, function(response){
				if(response.success){
					location.reload();
				}
			});
		});
		jQuery(document).on('click', '.be-disconnect-google', function() {
			let obj = jQuery(this);
			let data = {
				action : 'wpmajesty_disconnect_google',
				nonce  : wpmajesty_booking_script.ajax_nonce
			};
			jQuery.post(wpmajesty_booking_script.ajaxurl, data, function( resp ) {
				location.reload();
			});
		});
		jQuery(document).on('click', '.be-disconnect-zoom', function() {
			let obj = jQuery(this);
			let data = {
				action : 'wpmajesty_disconnect_zoom',
				nonce  : wpmajesty_booking_script.ajax_nonce
			};
			jQuery.post(wpmajesty_booking_script.ajaxurl, data, function( resp ) {
				location.reload();
			});
		});
    });
})(jQuery);