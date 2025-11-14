jQuery(document).ready(function () {
    /**************************/
    jQuery('a.kleo-quick-contact-link').html('<img src="https://makemedicaltrip.com/wp-content/uploads/2020/03/live-chat-2-1.png">').css({
        padding: '0',
        'background-color': 'transparent'
    });

    jQuery('.datepicker').datepicker();
    /***************************/
    jQuery('.hma_cc_step').each(function () {
        if (jQuery(this).hasClass('hma_cc_step_1')) {
            jQuery(this).fadeIn();
        }
    });
    jQuery(document).on('change', '.procedure_type', function (e) {
        jQuery('.no_destination_error').html('');
        jQuery('.destinations').html('<option value=""></option>');
        jQuery.ajax({
            type: "POST",
            url: ajax_url,
            data: {
                procedure_id: jQuery('.procedure_type').val(),
                action: 'hma_procedure_action',
                beforeSend: function () {
                    jQuery('.hma_ajax_wait').show();
                },
            },
            success: function (response) {
                jQuery('.hma_ajax_wait').hide();
                response = JSON.parse(response);
                if (response.has_data == 'yes') {
                    jQuery('.destination-hidden').removeClass('hidden');
                    jQuery('.destinations').html(response.options_html);
                } else {
                    jQuery('.destination-hidden').addClass('hidden');
                    jQuery('.no_destination_error').html('<p>No Destination is available please contact to admin</p>');
                }

            }
        });
    });
    /***************************/
    jQuery(document).on('click', '.hma_cc_form_submit,.save_for_future', function (form) {
        form.preventDefault();
        var classs = jQuery(this).prop("class")
        console.log(classs);
        var form_data = new FormData(jQuery('.hma_cc_form')[0]);
        form_data.append("action", 'cost_form_action');
        jQuery.ajax({
            url: ajax_url,
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            beforeSend: function () {
                jQuery('.hma_ajax_wait').show();
            },
            success: function (response) {
                jQuery('.hma_ajax_wait').hide();
                response = JSON.parse(response);
                if (response.error == 'no') {
                    jQuery('.result_tbl_wrap').html(response.table_html);
                }
            },
        });
    });
    /***************************/
    jQuery(document).on('change', '.add_galary_image', function () {
        var post_an_add_form = new FormData(jQuery('.hma_cc_form')[0]);
        post_an_add_form.append("action", 'xb_add_galary_image_action');
        jQuery.ajax({
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function (e) {
                    if (e.lengthComputable) {
                        var byte_loaded = parseFloat(e.loaded);
                        var byte_total = parseFloat(e.total);
                        var byte_loaded_percentage = parseFloat(byte_loaded / byte_total * 100).toFixed(2);
                        console.log(byte_loaded_percentage);
                        jQuery('.hma_ajax_wait').html('<div style="width:' + byte_loaded_percentage + '%" class="file_upload_progress">' + byte_loaded_percentage + '%</div>')
                    } else {
                        console.log('sorry');
                    }
                })
                return xhr;
            },
            url: ajax_url,
            type: 'POST',
            data: post_an_add_form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                jQuery('.hma_ajax_wait').show();
            },
            success: function (response) {
                jQuery('.hma_ajax_wait').hide();
                response = JSON.parse(response);
                var html = response.urls;
                jQuery('.galary_image_place').html(html);
                jQuery('.galary_image_id').val(jQuery('.galary_image_id').val() + response.ids);
                jQuery('.galary_image_placeholder,.file_upload_progress').addClass('hidden');
            },
        });
    });
    /***************************/
    jQuery(document).on('click', '.prevBtn', function () {
        var goto = jQuery(this).data('goto');
        jQuery('.hma_cc_step').hide();
        jQuery('.hma_cc_step_' + goto).fadeIn();
    });
    /***************************/
    jQuery(document).on('click', '.nextBtn', function () {
        var required = jQuery(this).data('required');
        var returne = true;
        if (required !== '') {
            required = required.split(',');
            jQuery(required).each(function (key, fieldclass) {
                jQuery('.' + fieldclass + '_error').html('');
                if (jQuery('.' + fieldclass).val() == '') {
                    jQuery('.' + fieldclass + '_error').html('field is required');
                    returne = false;
                }
            });
        }
        if (returne == true) {
            var goto = jQuery(this).data('goto');
            jQuery('.hma_cc_step').hide();
            jQuery('.hma_cc_step_' + goto).fadeIn();

            if (jQuery(window).width() <= 767) {
                jQuery('html, body').animate({
                    scrollTop: jQuery('.hma_cc_wraper').offset().top - 70

                }, 0.1);
            }
        }
    });
    /***************************/
    jQuery(document).on('click', '.remove_attachment', function () {
        var attachment_id = jQuery(this).data('attachmentid');
        if (confirm('Do you want to delete')) {
            jQuery.ajax({
                type: "POST",
                url: ajax_url,
                data: {
                    attachment_id: attachment_id,
                    action: 'hma_remove_document_action',
                    beforeSend: function () {
                        jQuery('.hma_ajax_wait').show();
                    },
                },
                success: function (response) {
                    jQuery('.hma_ajax_wait').hide();
                    jQuery('.document_' + attachment_id).fadeOut();
                }
            });
        }
    });
    /***************************/
    jQuery(document).on('click', '.hma_custom_form_btn_submit', function (form) {
        form.preventDefault();
        var form_data = new FormData(jQuery('.hma_custom_form')[0]);
        form_data.append("action", 'hma_homepage_custom_form');
        jQuery.ajax({
            url: ajax_url,
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            beforeSend: function () {
                jQuery('.hma_ajax_wait').show();
            },
            success: function (response) {
                response = JSON.parse(response);
                window.location = response.redirect;
            },
        });
    });
    /***************************/
    jQuery(document).on('click', '.grid-view', function () {
        jQuery('.grid').css('display', 'block');
        jQuery('.lists').css('display', 'none');
    });
    /************************/
    jQuery(document).on('click', '.grid-list', function () {
        jQuery('.grid').css('display', 'none');
        jQuery('.lists').css('display', 'block');
    });
    /****************************/
    jQuery(document).on('click', '.hma_dr_contact_model_opener', function () {
        jQuery('.hma_dr_contact_model').show();
        jQuery('.post_id').val(jQuery(this).data('post_id'));
    })
    /*****************************/
    jQuery(document).on('click', '.hma_dr_contact_model_close', function () {
        jQuery('.hma_dr_contact_model').hide();
    })
    /***************************/
    jQuery(document).on('submit', '.hma_contact_to_dir_form', function (form) {
        form.preventDefault();
        var form_data = new FormData(jQuery('.hma_contact_to_dir_form')[0]);
        form_data.append("action", 'hma_contact_to_dir_form_action');
        jQuery.ajax({
            url: ajax_url,
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            beforeSend: function () {
                jQuery('.hma_ajax_wait').show();
                jQuery('.hma_contact_to_dr_msg').html('');
            },
            success: function (response) {
                response = JSON.parse(response);
                if (response.error == 'no') {
                    jQuery('.hma_contact_to_dr_msg').addClass('alert alert-success').html(response.success_msg);
                    setTimeout(function () {
                        location.reload();
                    }, 2000);
                }
            },
        });
    });

    jQuery(document).on('submit', '.form-for-add-clinic', function (form) {
        form.preventDefault();
        var form_data = new FormData(jQuery('.form-for-add-clinic')[0]);
        
        // Check if payment is enabled
        var paymentEnabled = jQuery('input[name="payment_enabled"]').val() === '1';
        
        // Route to appropriate action
        if (paymentEnabled) {
            form_data.append("action", 'hma_form_for_add_clinic_with_payment');
        } else {
            form_data.append("action", 'hma_form_for_add_clinic');
        }
        
        jQuery.ajax({
            url: ajax_url,
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            beforeSend: function () {
                jQuery('.hma_ajax_wait').show();
                jQuery('.hma_add_clinic_msg').html('');
            },
            success: function (response) {
                response = JSON.parse(response);
                if (response.error == 'no') {
                    // If payment is enabled and we get a redirect URL, redirect to payment
                    if (paymentEnabled && response.redirect_url) {
                        jQuery('.hma_add_clinic_msg').addClass('alert alert-success').html('Redirecting to payment...');
                        setTimeout(function () {
                            window.location.href = response.redirect_url;
                        }, 1000);
                    } else {
                        // Free submission
                        jQuery('.hma_add_clinic_msg').addClass('alert alert-success').html('Your clinic added.');
                        setTimeout(function () {
                            location.reload();
                        }, 3000);
                    }
                } else {
                    var errorMsg = response.message || 'Submission failed.';
                    jQuery('.hma_add_clinic_msg').addClass('alert alert-danger').html(errorMsg);
                }
            },
            error: function() {
                jQuery('.hma_add_clinic_msg').addClass('alert alert-danger').html('An error occurred. Please try again.');
            }
        });
    });
    jQuery(document).on('change', '.add_clinic_image', function () {
        var post_an_add_form = new FormData(jQuery('.form-for-add-clinic')[0]);
        post_an_add_form.append("action", 'xb_add_clinic_image');
        jQuery.ajax({
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function (e) {
                    if (e.lengthComputable) {
                        var byte_loaded = parseFloat(e.loaded);
                        var byte_total = parseFloat(e.total);
                        var byte_loaded_percentage = parseFloat(byte_loaded / byte_total * 100).toFixed(2);
                        console.log(byte_loaded_percentage);
                        jQuery('.hma_ajax_wait').html('<div style="width:' + byte_loaded_percentage + '%" class="file_upload_progress">' + byte_loaded_percentage + '%</div>')
                    } else {
                        console.log('sorry');
                    }
                })
                return xhr;
            },
            url: ajax_url,
            type: 'POST',
            data: post_an_add_form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                jQuery('.hma_ajax_wait').show();
            },
            success: function (response) {
                jQuery('.hma_ajax_wait').hide();
                response = JSON.parse(response);
                jQuery('.clinic_photo_id').val(jQuery('.clinic_photo_id').val() + response.ids);
            },
        });
    });
    /*****************************************/
    jQuery(document).on('click', '.add_more_achivements', function () {
        var html = '<tr><td><input type="text" name="meta[achivements][]" class="form-control"></td></tr>';
        jQuery('.achivements_tbl tbody').append(html);
    });

    /****************************/
    jQuery(document).on('click', '.add_more_testimonial', function () {
        var html = '<tr><td><input type="number" max="5" min="1" name="comment[rating][]" class="form-control" required="required" placeholder="Raiting"></td><td><input type="text" name="comment[cmnt_name][]" class="form-control" required="required" placeholder="Name"></td><td><input type="email" name="comment[cmnt_email][]" class="form-control" required="required" placeholder="Email"></td></tr><tr><td colspan="3"><textarea class="form-control" name="comment[comment_content][]" required="required" placeholder="Description"></textarea></td></tr>';
        jQuery('.testimonial_tbl tbody').append(html);
    });
    /********************************/
    jQuery(document).on('change', '.directory-type', function () {

        var has_child = jQuery('.directory-type option:selected').data('children');
        var this_value = jQuery('.directory-type option:selected').val();
        hide_show_services_offered(has_child, this_value);

    });
    var has_child = jQuery('.directory-type option:selected').data('children');
    var this_value = jQuery('.directory-type option:selected').val();
    hide_show_services_offered(has_child, this_value);
    function hide_show_services_offered(has_child, this_value) {
        if (has_child == 'yes') {
            jQuery('.child_of_directory_type').each(function () {
                var child_of = jQuery(this).data('childof');
                console.log(this_value);
                console.log(child_of);
                if (child_of == this_value) {
                    jQuery(this).show();
                    //jQuery('.hma_addi_services_wrap').show();
                } else {
                    jQuery(this).hide();
                    //jQuery('.hma_addi_services_wrap').hide();
                }
            })
        } else {
//            jQuery('.hma_addi_services_wrap,.child_of_directory_type').hide();
            jQuery('.child_of_directory_type').hide();
        }
    }
    /****************************/
    jQuery(document).on('click', '.add_more_treament_offered', function () {
        var html = '<tr><td><input type="text" name="meta[additional_treatement_offered][]" class="form-control"></td></tr>';
        jQuery('.treatment_offered_tbl tbody').append(html);
        var length = jQuery('.treatment_offered_tbl tbody tr').length;
        if (length == 5) {
            jQuery('.add_more_treament_offered').hide();
        }
    });

    jQuery(document).on('click', '.add_more_services_offered', function () {
        var html = '<tr><td><input type="text" name="meta[additional_services_offered][]" class="form-control"></td></tr>';
        jQuery('.services_offered_tbl tbody').append(html);
        var length = jQuery('.services_offered_tbl tbody tr').length;
        if (length == 5) {
            jQuery('.add_more_services_offered').hide();
        }
    });
    /************************/
    jQuery(document).on('click', '.tNcModal_opner', function () {
        jQuery('.tNcModal').fadeIn();
    });
    jQuery(document).on('click', '.tNcModal_closer', function () {
        jQuery('.tNcModal').fadeOut();
    });
    /****************************/
    jQuery('.gfield_contains_required').find('input[type="checkbox"]').click();
    /*************************/

    jQuery(document).on('change', '.hma_create_map', function () {
        var attachment_id = jQuery(this).data('attachmentid');
        var addrs = jQuery("#address").val();
        var city = jQuery("#city").val();
        var state = jQuery("#state").val();
        var post_code = jQuery("#post_code").val();
        var country = jQuery("#clinic-country option:selected").text();
        var address = post_code + ' ' + city + ' ' + state + ' ' + country;

        jQuery.ajax({
            type: "POST",
            url: ajax_url,
            data: {
                address: address,
                action: 'hma_create_map_action',
                beforeSend: function () {
                },
            },
            success: function (response) {
                jQuery('#dvMap').html(response)
            }
        });
    });
});