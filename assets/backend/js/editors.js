jQuery.noConflict();
(function ($) {


    var urlParams = new URLSearchParams(window.location.search);
    var styleid = urlParams.get("styleid");
    var childid = "";
    var WRAPPER = $('#oxi-addons-preview-data').attr('template-wrapper');

    // Toast (9.12.5): save, rename, rearrange and delete results, errors, and hints for settings that only show
    // after Save. Markup in Admin_Render::render(), look in editor.css. opts: { key: data attribute with the text,
    // text: custom text, label: bold start, type: 'ok' | 'error' | 'info' }.
    var $toast = $('#oxi-iheu-ed-toast').appendTo(document.body);
    var toastTimer = null;
    function oxiToast(opts) {
        if (!$toast.length) {
            return;
        }
        clearTimeout(toastTimer);
        var $text = $toast.toggleClass('is-error', opts.type === 'error').toggleClass('is-info', opts.type === 'info').find('.oxi-iheu-ed-toast-text');
        $text.empty();
        if (opts.label) {
            $text.append($('<strong>').text(opts.label), document.createTextNode(' '));
        }
        $text.append(document.createTextNode(opts.text !== undefined ? opts.text : ($toast.attr('data-' + opts.key) || '')));
        $toast.prop('hidden', false).removeClass('is-in');
        $toast[0].offsetWidth; // restart the slide in
        $toast.addClass('is-in');
        toastTimer = setTimeout(function () {
            $toast.removeClass('is-in');
            toastTimer = setTimeout(function () {
                $toast.prop('hidden', true);
            }, 250);
        }, opts.type === 'error' ? 6000 : 2600);
    }
    $toast.on('click', '.oxi-iheu-ed-toast-close', function () {
        clearTimeout(toastTimer);
        $toast.removeClass('is-in').prop('hidden', true);
    });

    /**
     * Helper function to inject styles into preview (iframe or fallback)
     * @param {string} cls - CSS selector
     * @param {string} Cval - CSS value
     * @param {string} responsive - 'tab', 'mobile', or '' for desktop
     */
    /**
     * Helper function to inject styles into preview (iframe or fallback)
     * @param {string} cls - CSS selector
     * @param {string} Cval - CSS value
     * @param {string} responsive - 'tab', 'mobile', or '' for desktop
     */
    window.oxiInjectPreviewStyle = function(cls, Cval, responsive) {
        
        // Try iframe preview using Controller if ready
        if (window.PreviewController && PreviewController.isIframeReady) {
            PreviewController.injectStyles(Cval, cls, responsive || 'desktop');
            return;
        } 
        
        // Fallback: Try to access iframe directly (if Controller is not ready but iframe exists)
        var $iframe = $('#oxi-preview-iframe');
        if ($iframe.length) {
            try {
                var $iframeContents = $iframe.contents();
                if ($iframeContents.length && $iframeContents.find('#oxi-addons-preview-data').length) {
                    var $target = $iframeContents.find("#oxi-addons-preview-data");
                    var styleTag = '<style>#oxi-addons-preview-data ' + cls + '{' + Cval + '} </style>';
                    
                    if (responsive === 'tab') {
                        styleTag = '<style>@media only screen and (min-width : 669px) and (max-width : 993px){#oxi-addons-preview-data ' + cls + '{' + Cval + '}} </style>';
                    } else if (responsive === 'mobile') {
                        styleTag = '<style>@media only screen and (max-width : 668px){#oxi-addons-preview-data ' + cls + '{' + Cval + '}} </style>';
                    }
                    $target.append(styleTag);
                    return;
                }
            } catch (e) {
                // Cross-origin or access error, ensure we don't crash
            }
        }

        // Final Fallback: Append to current document (old method, strictly for no-iframe mode)
        if (responsive === 'tab') {
            $("#oxi-addons-preview-data").append('<style>@media only screen and (min-width : 669px) and (max-width : 993px){#oxi-addons-preview-data ' + cls + '{' + Cval + '}} </style>');
        } else if (responsive === 'mobile') {
            $("#oxi-addons-preview-data").append('<style>@media only screen and (max-width : 668px){#oxi-addons-preview-data ' + cls + '{' + Cval + '}} </style>');
        } else {
            $("#oxi-addons-preview-data").append('<style>#oxi-addons-preview-data ' + cls + '{' + Cval + '} </style>');
        }
    };

    /**
     * Helper to update text content in preview (iframe or fallback)
     */
    window.oxiUpdatePreviewText = function(cls, text) {
        // Try Controller
        if (window.PreviewController && PreviewController.isIframeReady) {
            var iframeSelector = cls.replace('#oxi-addons-preview-data ', '');
            var $el = $(PreviewController.iframeDoc).find(iframeSelector);
            $el.html(text);
            return;
        }

        // Fallback: Direct Iframe Access
        var $iframe = $('#oxi-preview-iframe');
        if ($iframe.length) {
            try {
                var $iframeContents = $iframe.contents();
                if ($iframeContents.length) {
                     var iframeSelector = cls.replace('#oxi-addons-preview-data ', '');
                     $iframeContents.find(iframeSelector).html(text);
                     return;
                }
            } catch(e) {}
        }

        // Final Fallback
        $(cls).html(text);
    };

    /**
     * Helper to update classes in preview (iframe or fallback)
     */
    window.oxiUpdatePreviewClass = function(cls, removeArr, addVal) {
        // Try Controller
        if (window.PreviewController && PreviewController.isIframeReady) {
            var iframeSelector = cls.replace('#oxi-addons-preview-data ', '');
            var $el = $(PreviewController.iframeDoc).find(iframeSelector);
            
            if(removeArr && removeArr.length > 0) {
                $.each(removeArr, function(i, v) { $el.removeClass(v); });
            }
            if(addVal) $el.addClass(addVal);
            return;
        }

        // Fallback: Direct Iframe Access
        var $iframe = $('#oxi-preview-iframe');
        var handled = false;
        if ($iframe.length) {
            try {
                var $iframeContents = $iframe.contents();
                if ($iframeContents.length) {
                    var iframeSelector = cls.replace('#oxi-addons-preview-data ', '');
                    var $el = $iframeContents.find(iframeSelector);
                    if ($el.length) {
                        if(removeArr && removeArr.length > 0) {
                            $.each(removeArr, function(i, v) { $el.removeClass(v); });
                        }
                        if(addVal) $el.addClass(addVal);
                        handled = true;
                    }
                }
            } catch(e) {}
        }
        
        if (handled) return;

        // Final Fallback
        if(removeArr && removeArr.length > 0) {
            $.each(removeArr, function(i, v) {
                $(cls).removeClass(v);
            });
        }
        if(addVal) {
            $(cls).addClass(addVal);
        }
    };

    function NEWRegExp(par = '') {
        return new RegExp(par, "g");
    }

    function replaceStr(str, find, replace) {
        for (var i = 0; i < find.length; i++) {
            str = str.replace(new RegExp(find[i], 'gi'), replace[i]);
        }
        return str;
    }

    // Line breaks and double spaces as the plugin stores them (<br>, &nbsp;): the renderer decodes rawdata with
    // stripslashes() first, which would turn an escaped \r\n into "rn" and break custom CSS.
    function oxiEncodeRawdata(rawdata) {
        rawdata = rawdata.replace(/  /g, '&nbsp;');
        rawdata = rawdata.replace(/\\r/g, '');
        rawdata = rawdata.replace(/\r/g, '');
        rawdata = rawdata.replace(/\n/g, '<br>');
        rawdata = rawdata.replace(/\\n/g, '<br>');
        return rawdata;
    }

    async function OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, callback) {
        if (functionname === "") {
            alert('Confirm Function Name');
            return false;
        }
        rawdata = oxiEncodeRawdata(rawdata);

        let result;
        try {
            result = await $.ajax({
                url: image_hover_settings.ajaxurl,
                method: 'POST',
                data: {
                    action: 'image_hover_settings',
                    _wpnonce: image_hover_settings.nonce,
                    functionname: functionname,
                    styleid: styleid,
                    childid: childid,
                    rawdata: rawdata
                }
            });
            try {
                return callback(JSON.parse(result));
            } catch (e) {
                return callback(result)
            }

        } catch (error) {
            console.log(error);

        }
    }

    function set_local_data(functionname, rawdata, styleid, childid) {
        if ('elements_template_render_data' === functionname) {
            return
        }

        $('#manual-style-functionname').val(functionname);
        $('#manual-style-rawdata').html(rawdata);
        $('#manual-style-styleid').val(styleid);
        $('#manual-style-childid').val(childid);
        $("#oxi-addons-manual-data-form").submit();

    }


    // The style form as the server expects it (the colour pickers keep the chosen value in oxilabvalue).
    function oxiFormRawdata() {
        $(".oxi-addons-minicolor, .oxi-addons-gradient-color").each(function () {
            var datavalue = $(this).attr("oxilabvalue");
            if (typeof datavalue !== typeof undefined && datavalue !== false) {
                $(this).val(datavalue);
            }
        });
        return JSON.stringify($("#oxi-addons-form-submit").serializeJSON({checkboxUncheckedValue: "0"}));
    }

    function OxiAddonsPreviewDataLoader() {
        // 9.12.5: the preview frame renders the editor's current form (posted as rawdata, cleaned like a save,
        // nothing stored), so every setting shows on change without a Save. The form targets the iframe by name.
        var $iframe = $('#oxi-preview-iframe');
        if ($iframe.length && $iframe.attr('src')) {
            var $form = $('#oxi-preview-post-form');
            if (!$form.length) {
                $form = $('<form method="post" id="oxi-preview-post-form" target="oxi-preview-iframe" style="display:none"><input type="hidden" name="rawdata"></form>').appendTo('body');
            }
            var src = $iframe.attr('src');
            $form.attr('action', src.indexOf('t=') > -1 ? src.replace(/t=\d+/, 't=' + Date.now()) : src + (src.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now());
            // Encoded like a save, so multi-line custom CSS keeps working after the preview re-renders.
            $form.find('[name=rawdata]').val(oxiEncodeRawdata(oxiFormRawdata()));
            if (window.PreviewController) {
                PreviewController.isIframeReady = false;
                PreviewController.clearStyles();
            }
            $form[0].submit();
            return;
        }

        // Method 3: Legacy (Hidden Div - only if no iframe exists)
        OxiAddonsTemplateSettings('elements_template_render_data', JSON.stringify($("#oxi-addons-form-submit").serializeJSON({checkboxUncheckedValue: "0"})), styleid, childid, function (callback) {
            $("#oxi-addons-preview-data").html(callback);
        });
    }

    function OxiAddonsModalConfirm(id, data) {
        $(id).html(data);
    }

    $("#addonsstylenamechange").on("click", function (e) {
        e.preventDefault();
        var rawdata = JSON.stringify($("#shortcode-addons-name-change-submit").serializeJSON({checkboxUncheckedValue: "0"}));
        var functionname = "template_name";
        $(this).html('<span class="dashicons dashicons-admin-generic"></span>');
        OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {
            OxiAddonsModalConfirm("#addonsstylenamechange", "Rename");
            oxiToast(callback === "success" ? { key: 'renamed' } : { key: 'error', type: 'error' });
        });
    });
    $("#oxi-addons-modal-rearrange").sortable({
        axis: 'y',
        update: function (event, ui) {
            var list_sortable = $(this).sortable('toArray').toString();
            $('#oxi-addons-list-rearrange-data').val(list_sortable);
        }
    });
    $("#oxi-addons-rearrange-data-modal-open").on("click", function () {
        var rawdata = 'rearrange_modal_data';
        var functionname = "elements_rearrange_modal_data";
        
        // Move modal to body to escape any parent stacking context issues
        $("#oxi-addons-list-rearrange-modal").appendTo("body");
        
        $("#modal-rearrange-store-file").hide();
        $("#oxi-addons-list-rearrange-saving").show();
        $("#oxi-addons-modal-rearrange").hide();
        $("#oxi-addons-list-rearrange-modal").modal("show");
        $("#oxi-addons-modal-rearrange").html('');
        var d = $("#modal-rearrange-store-file").html();
        $("#oxi-addons-list-rearrange-data").val('');
        OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {
            $.each($.parseJSON(callback), function (key, value) {
                data = d.replace(NEWRegExp("{{id}}"), key);
                $.each(value, function (k, v) {
                    data = data.replace(NEWRegExp('{{' + k + '}}'), v);
                });
                $("#oxi-addons-modal-rearrange").append(data);
                $("#oxi-addons-list-rearrange-saving").hide();
                $("#oxi-addons-modal-rearrange").show();
            });
        });
    });
    $("#oxi-addons-setting-rebuild").on("click", function (e) {
        e.preventDefault();
        $(this).html('Wait..');
        var rawdata = 'rebuild';
        var styleid = $(this).data('value');
        var functionname = "elements_template_rebuild_data";
        OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {

            if (callback === "success") {
                setTimeout(function () {
                    location.reload();
                }, 1500);
            }
        });
    });
    $("#oxi-addons-list-rearrange-submit").on("click", function (e) {
        e.preventDefault();
        $(this).val('Savings..');
        var rawdata = $('#oxi-addons-list-rearrange-data').val();
        if (rawdata === '') {
            $(this).val('Save');
            oxiToast({ type: 'error', text: 'Drag the items into the order you want first.' });
            return false;
        }
        var functionname = "elements_template_rearrange_save_data";
        OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {

            $("#oxi-addons-list-rearrange-submit").val('Save');
            if (callback === "success") {
                $("#oxi-addons-list-rearrange-modal").modal("hide");
                oxiToast({ key: 'rearranged' });
                OxiAddonsPreviewDataLoader();
            } else {
                oxiToast({ key: 'error', type: 'error' });
            }
        });
    });
    $("#oxi-addons-templates-submit").on("click", function (e) {
        e.preventDefault();
        var rawdata = oxiFormRawdata();
        var functionname = "elements_template_style";
        $(this).html('<span class="dashicons dashicons-admin-generic"></span>');
        OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {

            OxiAddonsModalConfirm("#oxi-addons-templates-submit", "Save");
            if (callback === "success") {
                oxiToast({ key: 'saved' });
                OxiAddonsPreviewDataLoader();
            } else {
                // Not saved (for example Custom CSS was refused): the reason as text.
                oxiToast({ type: 'error', text: typeof callback === "string" && callback !== "" ? callback : $toast.attr('data-error') });
            }
        });
    });
    $("#oxi-template-modal-submit").on("click", function (e) {
        e.preventDefault();
        var rawdata = JSON.stringify($("#oxi-template-modal-form").serializeJSON({checkboxUncheckedValue: "0"}));
        var functionname = "elements_template_modal_data";
        var childid = $("#shortcodeitemid").val();
        $(this).html('<span class="dashicons dashicons-admin-generic"></span>');
        OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {
            $("#oxi-addons-list-data-modal").modal("hide");
            OxiAddonsModalConfirm("#oxi-template-modal-submit", "Submit");
            oxiToast(callback === "success" ? { key: 'item' } : { key: 'error', type: 'error' });
            OxiAddonsPreviewDataLoader();
        });
    });
    $("#shortcode-addons-style-change-submit-button").on("click", function (e) {
        e.preventDefault();
        var tr = $(this).attr('premium');
        if (tr !== 'ache') {
            alert("Sorry Template Changer Works with only Premium Version :( ")
            return false;
        }
        var status = confirm("Do you Want to Change Template? If you change Template sometimes style not work properlly and you need to customize it.");
        if (status === false) {
            return false;
        } else {
            var functionname = "template_change";
            var rawdata = $("#shortcode-current-style-name").val();
            var styleid = $("#shortcode-addons-style-change-submit-id").val();
            $(this).html('Wait');
            OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {
                location.reload();
            });
        }
    });

    function ShortCodeMultipleSelector_Handler($value) {
        return $value.replace(/{{[0-9a-zA-Z.?:_-]+}}/g, function (match, contents, offset, input_string) {
            var m = match.replace(/{{/g, "").replace(/}}/g, "");
            var arr = m.split('.');
            if (m.indexOf("SIZE") != -1) {
                m = m.replace(/.SIZE/g, $("#" + arr[0] + '-size').val());
            }
            if (m.indexOf("UNIT") != -1) {
                m = m.replace(/.UNIT/g, $("#" + arr[0] + '-choices').val());
            }
            if (m.indexOf("VALUE") != -1) {
                m = m.replace(/.VALUE/g, $("#" + arr[0]).val());
            }
            m = m.replace(NEWRegExp(arr[0]), '');
            return m;
        });
    }

    // Expose actions for iframe communication
    window.oxiPreviewActions = {
        edit: function(childid) {
            $('#oxi-template-modal-form')[0].reset();
            var rawdata = "edit";
            var functionname = "elements_template_modal_data_edit";
            OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {
                if (callback === "Go to hell") {
                    alert("Data Error");
                } else {
                    $("#shortcode-addons-template-modal-form input[type='checkbox']").attr('checked', false);
                    $.each($.parseJSON(callback), function (key, value) {
                        var tp = $('input[name="' + key + '"]').attr("type");
                        if (typeof tp !== 'undefined') {
                            if (tp === 'radio') {
                                $('input[name=' + key + ']').val([value]);
                            } else if (tp === 'checkbox') {
                                if (value != '0') {
                                    $('input[name=' + key + ']').attr('checked', 'true');
                                } else {
                                    $('input[name=' + key + ']').prop('checked', false).removeAttr('checked');
                                }
                            } else if (tp === 'hidden') {
    
                                $('input[name=' + key + ']').val(value);
                                if ($('input[name=' + key + ']').hasClass('shortcode-addons-media-control-link')) {
                                    $('#' + key).siblings('.shortcode-addons-media-control').removeClass('shortcode-addons-media-control-hidden-button');
                                    $('input[name=' + key + ']').siblings('.shortcode-addons-media-control').children('.shortcode-addons-media-control-image-load').css({'background-image': 'url(' + value + ')'});
                                }
                            } else {
                                $("#" + key).val(value);
                            }
                        } else {
                            $("#" + key).val(value);
                        }
                    });
                    $("[data-condition]").each(function (index, value) {
                        $(this).addClass('shortcode-addons-form-conditionize');
                    });
                    $('.shortcode-addons-form-conditionize').conditionize();
                    $('.shortcode-control-type-select .shortcode-addons-select-input').each(function (e) {
                        $id = $(this).attr('id');
                        $('#' + $id).select2({width: '100%'});
                    });
                    $("#oxi-template-modal-submit").html("Submit");
                    $("#oxi-addons-list-data-modal").modal("show");
                }
            });
        },
        clone: function(childid) {
            var rawdata = "delete";
            var functionname = "elements_template_modal_data_clone";
            OxiAddonsTemplateSettings(functionname, rawdata, styleid, childid, function (callback) {
                if (callback === "done") {
                    OxiAddonsPreviewDataLoader();
                } else {
                    oxiToast({ key: 'error', type: 'error' });
                }
            });
        },
        delete: function(childid) {
            // The styled confirmation below; the browser confirm() only when the dialog is missing.
            if (!$deleteDialog.length) {
                if (confirm("Do you Want to Delete this?")) {
                    deleteItem(childid, function () {});
                }
                return false;
            }
            deleteChildId = childid;
            deleteDialogStatus('');
            $deleteDialog.find('button').prop('disabled', false);
            $deleteDialog.prop('hidden', false);
            $('body').addClass('oxi-iheu-set-dialog-open');
            setTimeout(function () {
                $('#oxi-iheu-delete-item-submit').trigger('focus');
            }, 50);
            return false;
        }
    };

    // Delete item dialog (9.12.4): the Settings page dialog markup printed by Admin_Render::render().
    var $deleteDialog = $('#oxi-iheu-delete-item-dialog');
    var deleteChildId = null;
    var deleteBusy = false;

    function deleteDialogStatus(state) {
        var $status = $deleteDialog.find('.oxi-iheu-set-dialog-status');
        $status.attr('data-state', state).text(state ? $status.attr('data-' + state) : '');
    }

    function closeDeleteDialog() {
        if (deleteBusy) {
            return;
        }
        $deleteDialog.prop('hidden', true);
        $('body').removeClass('oxi-iheu-set-dialog-open');
        deleteChildId = null;
    }

    // Runs the delete; done(true) when the server answered "done", done(false) otherwise.
    function deleteItem(childid, done) {
        var answered = false;
        OxiAddonsTemplateSettings('elements_template_modal_data_delete', 'delete', styleid, childid, function (callback) {
            answered = true;
            if (callback === 'done') {
                OxiAddonsPreviewDataLoader();
            }
            done(callback === 'done');
        }).then(function () {
            if (!answered) {
                done(false);
            }
        });
    }

    $deleteDialog.on('click', '[data-oxi-iheu-close]', closeDeleteDialog);
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $deleteDialog.length && !$deleteDialog.prop('hidden')) {
            closeDeleteDialog();
        }
    });
    $('#oxi-iheu-delete-item-submit').on('click', function () {
        if (!deleteChildId || deleteBusy) {
            return;
        }
        deleteBusy = true;
        deleteDialogStatus('saving');
        $deleteDialog.find('button').prop('disabled', true);
        deleteItem(deleteChildId, function (ok) {
            deleteBusy = false;
            $deleteDialog.find('button').prop('disabled', false);
            if (ok) {
                closeDeleteDialog();
                oxiToast({ key: 'deleted' });
            } else {
                deleteDialogStatus('error');
            }
        });
    });

    // Box shadow groups (9.12.5): the Shadow switch reloads the preview (the saved CSS decides), the inset or
    // outset choice re-applies the shadow through the group's colour field.
    $(document.body).on('change', '.shortcode-control-type-switcher input[name$="-shadow"]', function () {
        if ($('#' + $(this).attr('name').replace(/-shadow$/, '') + '-color').length) {
            OxiAddonsPreviewDataLoader();
        }
    });
    $(document.body).on('change', '.shortcode-control-type-choose input[name$="-type"]', function () {
        $('#' + $(this).attr('name').replace(/-type$/, '') + '-color').trigger('change');
    });

    // Custom CSS (9.12.5): shown in the preview as it is typed, as text in its own style element.
    $(document.body).on('keyup change', '#image-hover-custom-css', function () {
        if (!window.PreviewController || !PreviewController.isIframeReady || !PreviewController.iframeDoc) {
            return;
        }
        var doc = PreviewController.iframeDoc;
        var tag = doc.getElementById('ih-custom-css');
        if (!tag) {
            tag = doc.createElement('style');
            tag.id = 'ih-custom-css';
            doc.body.appendChild(tag);
        }
        tag.textContent = $(this).val();
    });

    // Settings without a CSS mapping (9.12.5): re-render the preview from the current form, so animation, carousel,
    // dynamic query and switch settings show at once. Everything that paints the preview itself carries retundata
    // (or custom for the shadow groups) or already reloads it (control-loader, icon, image).
    var previewRenderTimer = null;
    $('#oxi-addons-form-submit').on('change keyup', 'input, select, textarea', function (e) {
        var $el = $(this);
        var $ctrl = $el.closest('.shortcode-form-control');
        var name = $el.attr('name') || '';
        if (!$ctrl.length || $ctrl.hasClass('shortcode-addons-control-loader') || $ctrl.is('.shortcode-control-type-icon, .shortcode-control-type-image')) {
            return;
        }
        if ($el.is('[type=hidden]') || $el.closest('.shortcode-addons-form-repeater-store').length || name === '' || name === 'image-hover-custom-css') {
            return;
        }
        if (/-choices$/.test(name) || /-shadow$/.test(name) || (/-type$/.test(name) && $ctrl.hasClass('shortcode-control-type-choose') && $('#' + name.replace(/-type$/, '') + '-color').length)) {
            return;
        }
        // A font picked in Typography: its CSS shows at once, but the frame only loads the Google Font on a render.
        if ($el.hasClass('shortcode-addons-family') && e.type === 'change') {
            clearTimeout(previewRenderTimer);
            previewRenderTimer = setTimeout(OxiAddonsPreviewDataLoader, 50);
            return;
        }
        var ret = $el.attr('retundata') || $el.closest('.shortcode-form-choices').attr('retundata') || $el.attr('custom') || '';
        // An empty selector list ([] or {}) is no mapping either: the background size and attachment selects, for example.
        if (ret !== '' && ret !== '[]' && ret !== '{}') {
            return;
        }
        if (e.type === 'keyup' && !$el.is('input[type=text], input[type=number], textarea')) {
            return;
        }
        clearTimeout(previewRenderTimer);
        previewRenderTimer = setTimeout(OxiAddonsPreviewDataLoader, e.type === 'keyup' ? 500 : 50);
    });


    $("body").on("click", ".shortcode-addons-template-item-edit", function (e) {
        e.preventDefault();
        window.oxiPreviewActions.edit($(this).attr("value"));
    });


    $("body").on("click", ".shortcode-addons-template-item-clone", function (e) {
        e.preventDefault();
        window.oxiPreviewActions.clone($(this).attr("value"));
    });
    
    $("body").on("click", ".shortcode-addons-template-item-delete", function (e) {
        e.preventDefault();
        window.oxiPreviewActions.delete($(this).attr("value"));
    });


    $(document.body).on("keyup", ".shortcode-control-type-text input", function (e) {
        $input = $(this);
        if ($input.attr("retundata") !== '') {
            e.preventDefault();
            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (el, obj) {
                if (el.indexOf('{{KEY}}') != -1) {
                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                }
                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                oxiUpdatePreviewText(cls, $input.val());
            });
        }
    });
    $(document.body).on("keyup", ".shortcode-control-type-textarea textarea", function (e) {
        $input = $(this);
        if ($input.attr("retundata") !== '') {
            e.preventDefault();
            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (el, obj) {
                if (el.indexOf('{{KEY}}') != -1) {
                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                }
                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                oxiUpdatePreviewText(cls, $input.val());
            });
        }
    });
    $(".shortcode-control-type-number input").on("keyup change input", function () {
        $input = $(this);
        if ($input.attr("retundata") !== '') {
            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (el, obj) {
                if (el.indexOf('{{KEY}}') != -1) {
                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                }
                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                var Cval = obj.replace(NEWRegExp("{{VALUE}}"), $input.val());
                if (Cval.indexOf("{{") != -1) {
                    Cval = ShortCodeMultipleSelector_Handler(Cval);
                }
                if ($input.attr('responsive') === 'tab') {
                    oxiInjectPreviewStyle(cls, Cval, 'tab');
                } else if ($input.attr('responsive') === 'mobile') {
                    oxiInjectPreviewStyle(cls, Cval, 'mobile');
                } else {
                    oxiInjectPreviewStyle(cls, Cval, '');
                }
            });
            if ($input.val() === '') {
                OxiAddonsPreviewDataLoader();
            }
        }
    });
    $(".shortcode-control-type-select select").on("change", function (e) {
        $input = $(this);
        if ($input.attr("retundata") !== '') {
            id = $(this).attr('id');
            var arr = [];
            $("#" + id + " option").each(function () {
                arr.push($(this).val());
            });
            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (key, obj) {
                if (key.indexOf('{{KEY}}') != -1) {
                    key = key.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                }
                $.each(obj, function (k, o) {
                    var cls = key.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    if (o.type === 'CSS') {
                        var Cval = o.value.replace(NEWRegExp("{{VALUE}}"), $input.val());
                        if ($input.attr('responsive') === 'tab') {
                            oxiInjectPreviewStyle(cls, Cval, 'tab');
                        } else if ($input.attr('responsive') === 'mobile') {
                            oxiInjectPreviewStyle(cls, Cval, 'mobile');
                        } else {
                            oxiInjectPreviewStyle(cls, Cval, '');
                        }
                    } else {
                        oxiUpdatePreviewClass(cls, arr, $input.val());
                    }

                });
            });
            if ($input.val() === '') {
                OxiAddonsPreviewDataLoader();
            }
        }

    });
    $(document.body).on("click", ".shortcode-control-type-choose input", function (e) {
        name = $(this).attr('name');
        $value = $(this).val();
        if ($(this).parent('.shortcode-form-choices').attr("retundata") !== '') {
            var arr = [];
            $("input[name=" + name + "]").each(function () {
                arr.push($(this).val());
            });
            $input = $(this).parent('.shortcode-form-choices');
            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (key, obj) {
                if (key.indexOf('{{KEY}}') != -1) {
                    key = key.replace(NEWRegExp("{{KEY}}"), name.split('saarsa')[1]);
                }
                $.each(obj, function (k, o) {
                    var cls = key.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    if (o.type === 'CSS') {
                        var Cval = o.value.replace(NEWRegExp("{{VALUE}}"), $value);
                        if ($input.attr('responsive') === 'tab') {
                            oxiInjectPreviewStyle(cls, Cval, 'tab');
                        } else if ($input.attr('responsive') === 'mobile') {
                            oxiInjectPreviewStyle(cls, Cval, 'mobile');
                        } else {
                            oxiInjectPreviewStyle(cls, Cval, '');
                        }
                    } else {
                        oxiUpdatePreviewClass(cls, arr, $value);
                    }
                });
            });
            if ($(this).val() === '') {
                OxiAddonsPreviewDataLoader();
            }
        }

    });
    $('.oxi-addons-minicolor').each(function () {
        $(this).minicolors({
            control: $(this).attr('data-control') || 'hue',
            defaultValue: $(this).attr('data-defaultValue') || '',
            format: $(this).attr('data-format') || 'hex',
            keywords: $(this).attr('data-keywords') || 'transparent' || 'initial' || 'inherit',
            inline: $(this).attr('data-inline') === 'true',
            letterCase: $(this).attr('data-letterCase') || 'lowercase',
            opacity: $(this).attr('data-opacity'),
            position: $(this).attr('data-position') || 'bottom left',
            swatches: $(this).attr('data-swatches') ? $(this).attr('data-swatches').split('|') : [],
            change: function (value, opacity) {
                if (!value)
                    return;
                if (opacity)
                    value += ', ' + opacity;
                if (typeof console === 'object') {
                    // console.log(value);
                }
            },
            theme: 'bootstrap'
        });
    });
    $(".shortcode-control-type-color input").on("keyup change", function () {
        $input = $(this);
        $custom = $input.attr("custom");
        if ($input.attr("retundata") !== '') {
            if ($custom === '') {
                var $data = JSON.parse($input.attr("retundata"));
                $.each($data, function (el, obj) {
                    if (el.indexOf('{{KEY}}') != -1) {
                        el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                    }
                    var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    var Cval = obj.replace(NEWRegExp("{{VALUE}}"), $input.val());
                    if ($input.attr('responsive') === 'tab') {
                        oxiInjectPreviewStyle(cls, Cval, 'tab');
                    } else if ($input.attr('responsive') === 'mobile') {
                        oxiInjectPreviewStyle(cls, Cval, 'mobile');
                    } else {
                        oxiInjectPreviewStyle(cls, Cval, '');
                    }
                });
                if ($input.val() === '') {
                    $input.siblings('.minicolors-swatch').children('.minicolors-swatch-color').css('background-color', 'transparent');
                    OxiAddonsPreviewDataLoader();
                }
            } else {
                var $data = JSON.parse($input.attr("retundata"));
                $custom = $custom.split("|||||");
                $id = $custom[0];
                $VALUE = '';
                if ($custom[1] === 'text-shadow') {
                    $color = $('#' + $id + "-color").val();
                    $blur = $('#' + $id + "-blur-size").val();
                    $horizontal = $('#' + $id + "-horizontal-size").val();
                    $vertical = $('#' + $id + "-vertical-size").val();
                    $true = (($blur === '0' && $horizontal === '0' && $vertical === '0') || !$blur || !$horizontal || !$vertical) ? true : false;
                    if ($true === false) {
                        $VALUE = 'text-shadow: ' + $horizontal + 'px ' + $vertical + 'px ' + $blur + 'px ' + $color + ';';
                    } else {
                        OxiAddonsPreviewDataLoader();
                    }
                } else if ($custom[1] === 'box-shadow') {
                    $type = $('input[name="' + $id + '-type"]:checked').val();
                    $color = $('#' + $id + "-color").val();
                    $blur = $('#' + $id + "-blur-size").val();
                    $spread = $('#' + $id + "-spread-size").val();
                    $horizontal = $('#' + $id + "-horizontal-size").val();
                    $vertical = $('#' + $id + "-vertical-size").val();
                    $true = (($blur === '0' && $spread === '0' && $horizontal === '0' && $vertical === '0') || !$blur || !$spread || !$horizontal || !$vertical) ? true : false;
                    if ($('#' + $id + '-shadow').length && !$('#' + $id + '-shadow').is(':checked')) {
                        $true = true; // the Shadow switch is off (9.12.5)
                    }
                    if ($true === false) {
                        $VALUE = 'box-shadow: ' + $type + ' ' + $horizontal + 'px ' + $vertical + 'px ' + $blur + 'px ' + $spread + 'px ' + $color + ';';
                    } else {
                        OxiAddonsPreviewDataLoader();
                    }
                }

                $.each($data, function (el, obj) {
                    if (el.indexOf('{{KEY}}') != -1) {
                        el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                    }
                    var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    var Cval = obj.replace(NEWRegExp("{{VALUE}}"), $VALUE);
                    if ($input.attr('responsive') === 'tab') {
                        oxiInjectPreviewStyle(cls, Cval, 'tab');
                    } else if ($input.attr('responsive') === 'mobile') {
                        oxiInjectPreviewStyle(cls, Cval, 'mobile');
                    } else {
                        oxiInjectPreviewStyle(cls, Cval, '');
                    }
                });
            }
        }
    });
    $(".shortcode-control-type-font input").on("change", function () {
        $input = $(this);
        if ($(this).attr("retundata") !== '') {
            var font = $input.val().replace(/\+/g, ' ');
            font = font.split(':');
            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (el, obj) {
                if (el.indexOf('{{KEY}}') != -1) {
                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                }
                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                var Cval = obj.replace(NEWRegExp("{{VALUE}}"), font[0]);
                if ($input.attr('responsive') === 'tab') {
                    oxiInjectPreviewStyle(cls, Cval, 'tab');
                } else if ($input.attr('responsive') === 'mobile') {
                    oxiInjectPreviewStyle(cls, Cval, 'mobile');
                } else {
                    oxiInjectPreviewStyle(cls, Cval, '');
                }
            });
        }
    });


    function ShortCodeFormSliderINT(ID = '') {
        $this = $('.shortcode-form-slider');
        if (ID !== '') {
            $this = ID.find('.shortcode-form-slider');
        }
        $this.each(function (key, value) {
            var $This = $(this);
            if (!$This.parents('.shortcode-addons-form-repeater-store').length) {

                var $input = $This.siblings('.shortcode-form-slider-input').children('input');
                var step = parseFloat($(this).siblings('.shortcode-form-slider-input').children('input').attr('step'));
                var min = parseFloat($(this).siblings('.shortcode-form-slider-input').children('input').attr('min'));
                var max = parseFloat($(this).siblings('.shortcode-form-slider-input').children('input').attr('max'));
                // A saved value the control can't read leaves these empty; skip this one slider instead of stopping the whole editor.
                if (isNaN(step) || isNaN(min) || isNaN(max) || step <= 0 || max <= min) {
                    return;
                }
                if (step % 1 == 0) {
                    decimals = 0;
                } else if (step % 0.1 == 0) {
                    decimals = 1;
                } else if (step % 0.01 == 0) {
                    decimals = 2;
                } else {
                    decimals = 3;
                }
                noUiSlider.create(value, {
                    animate: true,
                    start: $input.val(),
                    step: step,
                    connect: 'lower',
                    range: {
                        'min': min,
                        'max': max
                    },
                    format: wNumb({
                        decimals: decimals
                    })
                });
                value.noUiSlider.on('slide', function (v) {
                    $input.val(v);
                    $custom = $input.attr("custom");
                    if ($input.attr("retundata") !== '') {
                        if ($custom === '') {
                            var $data = JSON.parse($input.attr("retundata"));
                            $.each($data, function (el, obj) {
                                if (el.indexOf('{{KEY}}') != -1) {
                                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                                }
                                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                                var Cval = obj.replace(NEWRegExp("{{SIZE}}"), v);
                                Cval = Cval.replace(NEWRegExp("{{UNIT}}"), $input.attr('unit'));
                                if (Cval.indexOf("{{") != -1) {
                                    Cval = ShortCodeMultipleSelector_Handler(Cval);
                                }
                                if ($input.attr('responsive') === 'tab') {
                                    oxiInjectPreviewStyle(cls, Cval, 'tab');
                                } else if ($input.attr('responsive') === 'mobile') {
                                    oxiInjectPreviewStyle(cls, Cval, 'mobile');
                                } else {
                                    oxiInjectPreviewStyle(cls, Cval, '');
                                }
                            });
                        } else {
                            var $data = JSON.parse($input.attr("retundata"));
                            $custom = $custom.split("|||||");
                            $id = $custom[0];
                            $VALUE = '';
                            if ($custom[1] === 'text-shadow') {
                                $color = $('#' + $id + "-color").val();
                                $blur = $('#' + $id + "-blur-size").val();
                                $horizontal = $('#' + $id + "-horizontal-size").val();
                                $vertical = $('#' + $id + "-vertical-size").val();
                                $true = (($blur === '0' && $horizontal === '0' && $vertical === '0') || !$blur || !$horizontal || !$vertical) ? true : false;
                                if ($true === false) {
                                    $VALUE = 'text-shadow: ' + $horizontal + 'px ' + $vertical + 'px ' + $blur + 'px ' + $color + ';';
                                } else {
                                    OxiAddonsPreviewDataLoader();
                                }
                            } else if ($custom[1] === 'box-shadow') {
                                $type = $('input[name="' + $id + '-type"]:checked').val();
                                $color = $('#' + $id + "-color").val();
                                $blur = $('#' + $id + "-blur-size").val();
                                $spread = $('#' + $id + "-spread-size").val();
                                $horizontal = $('#' + $id + "-horizontal-size").val();
                                $vertical = $('#' + $id + "-vertical-size").val();
                                $true = (($blur === '0' && $spread === '0' && $horizontal === '0' && $vertical === '0') || !$blur || !$spread || !$horizontal || !$vertical) ? true : false;
                                if ($('#' + $id + '-shadow').length && !$('#' + $id + '-shadow').is(':checked')) {
                                    $true = true; // the Shadow switch is off (9.12.5)
                                }
                                if ($true === false) {
                                    $VALUE = 'box-shadow: ' + $type + ' ' + $horizontal + 'px ' + $vertical + 'px ' + $blur + 'px ' + $spread + 'px ' + $color + ';';
                                } else {
                                    OxiAddonsPreviewDataLoader();
                                }
                            }
                            $.each($data, function (el, obj) {
                                if (el.indexOf('{{KEY}}') != -1) {
                                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                                }
                                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                                var Cval = obj.replace(NEWRegExp("{{VALUE}}"), $VALUE);
                                if (Cval.indexOf("{{") != -1) {
                                    Cval = ShortCodeMultipleSelector_Handler(Cval);
                                }
                                if ($input.attr('responsive') === 'tab') {
                                    oxiInjectPreviewStyle(cls, Cval, 'tab');
                                } else if ($input.attr('responsive') === 'mobile') {
                                    oxiInjectPreviewStyle(cls, Cval, 'mobile');
                                } else {
                                    oxiInjectPreviewStyle(cls, Cval, '');
                                }
                            });
                        }
                    }
                });
            }
        });
    }

    ShortCodeFormSliderINT();
    $(".shortcode-form-slider-input input").on("keyup change input", function () {
        $input = $(this);
        $custom = $input.attr("custom");
        var html5Slider = $(this).parent().siblings('.shortcode-form-slider');
        html5Slider = html5Slider[0];
        var val = $(this).val();
        html5Slider.noUiSlider.set(val);
        if ($input.attr("retundata") !== '') {

            if ($custom === '') {
                var $data = JSON.parse($input.attr("retundata"));
                $.each($data, function (el, obj) {
                    if (el.indexOf('{{KEY}}') != -1) {
                        el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                    }
                    var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    var Cval = obj.replace(NEWRegExp("{{SIZE}}"), $input.val());
                    Cval = Cval.replace(NEWRegExp("{{UNIT}}"), $input.attr('unit'));
                    if (Cval.indexOf("{{") != -1) {
                        Cval = ShortCodeMultipleSelector_Handler(Cval);
                    }
                    if ($input.attr('responsive') === 'tab') {
                        oxiInjectPreviewStyle(cls, Cval, 'tab');
                    } else if ($input.attr('responsive') === 'mobile') {
                        oxiInjectPreviewStyle(cls, Cval, 'mobile');
                    } else {
                        oxiInjectPreviewStyle(cls, Cval, '');
                    }
                });
            } else {
                var $data = JSON.parse($input.attr("retundata"));
                $custom = $custom.split("|||||");
                $id = $custom[0];
                $VALUE = '';
                if ($custom[1] === 'text-shadow') {
                    $color = $('#' + $id + "-color").val();
                    $blur = $('#' + $id + "-blur-size").val();
                    $horizontal = $('#' + $id + "-horizontal-size").val();
                    $vertical = $('#' + $id + "-vertical-size").val();
                    $true = (($blur === '0' && $horizontal === '0' && $vertical === '0') || !$blur || !$horizontal || !$vertical) ? true : false;
                    if ($true === false) {
                        $VALUE = 'text-shadow: ' + $horizontal + 'px ' + $vertical + 'px ' + $blur + 'px ' + $color + ';';
                    } else {
                        OxiAddonsPreviewDataLoader();
                    }
                } else if ($custom[1] === 'box-shadow') {
                    $type = $('input[name="' + $id + '-type"]:checked').val();
                    $color = $('#' + $id + "-color").val();
                    $blur = $('#' + $id + "-blur-size").val();
                    $spread = $('#' + $id + "-spread-size").val();
                    $horizontal = $('#' + $id + "-horizontal-size").val();
                    $vertical = $('#' + $id + "-vertical-size").val();
                    $true = (($blur === '0' && $spread === '0' && $horizontal === '0' && $vertical === '0') || !$blur || !$spread || !$horizontal || !$vertical) ? true : false;
                    if ($('#' + $id + '-shadow').length && !$('#' + $id + '-shadow').is(':checked')) {
                        $true = true; // the Shadow switch is off (9.12.5)
                    }
                    if ($true === false) {
                        $VALUE = 'box-shadow: ' + $type + ' ' + $horizontal + 'px ' + $vertical + 'px ' + $blur + 'px ' + $spread + 'px ' + $color + ';';
                    } else {
                        OxiAddonsPreviewDataLoader();
                    }
                }
                $.each($data, function (el, obj) {
                    if (el.indexOf('{{KEY}}') != -1) {
                        el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                    }
                    var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    var Cval = obj.replace(NEWRegExp("{{VALUE}}"), $VALUE);
                    if (Cval.indexOf("{{") != -1) {
                        Cval = ShortCodeMultipleSelector_Handler(Cval);
                    }
                    if ($input.attr('responsive') === 'tab') {
                        oxiInjectPreviewStyle(cls, Cval, 'tab');
                    } else if ($input.attr('responsive') === 'mobile') {
                        oxiInjectPreviewStyle(cls, Cval, 'mobile');
                    } else {
                        oxiInjectPreviewStyle(cls, Cval, '');
                    }
                });
            }
            if ($input.val() === '') {
                OxiAddonsPreviewDataLoader();
            }
        }


    });
    $(".shortcode-control-type-slider .shortcode-form-units-choices-label").click(function () {
        $(this).data('oxiUnitRan', Date.now());
        var id = "#" + $(this).attr('for');
        var input = $(this).parent().siblings('.shortcode-form-control-input-wrapper').children('.shortcode-form-slider-input').children('input');
        input.attr('min', $(id).attr('min'));
        input.attr('max', $(id).attr('max'));
        input.attr('step', $(id).attr('step'));
        input.attr('unit', $(id).val());
        var step = parseFloat($(id).attr('step'));
        var min = parseFloat($(id).attr('min'));
        var max = parseFloat($(id).attr('max'));
        var start = input.attr('default-value');
        if (step % 1 == 0) {
            decimals = 0;
        } else if (step % 0.1 == 0) {
            decimals = 1;
        } else if (step % 0.01 == 0) {
            decimals = 2;
        } else {
            decimals = 3;
        }

        var html5Slider = $(this).parent().siblings('.shortcode-form-control-input-wrapper').children('.shortcode-form-slider');
        html5Slider = html5Slider[0];
        html5Slider.noUiSlider.updateOptions({
            start: start,
            step: step,
            range: {
                'min': min,
                'max': max
            },
            format: wNumb({
                decimals: decimals
            })
        });
        // 9.12.5: the preview follows the unit change (the radio is checked right after this handler).
        setTimeout(function () {
            input.trigger('change');
        }, 0);
    });
    // 9.12.5: a unit radio changed without its label (keyboard, or a script): run the label's handler once.
    $(document.body).on('change', '.shortcode-form-units-choices input[type=radio]', function () {
        var $label = $('label[for="' + this.id + '"]').first();
        if ($label.length && Date.now() - ($label.data('oxiUnitRan') || 0) > 150) {
            $label.triggerHandler('click');
        }
    });
    $(".shortcode-form-link-dimensions").click(function () {
        $(this).toggleClass("link-dimensions-unlink");
    });
    $(".shortcode-control-type-dimensions .shortcode-form-units-choices-label").click(function () {
        $(this).data('oxiUnitRan', Date.now());
        var id = "#" + $(this).attr('for');
        var input = $(this).parent().siblings('.shortcode-form-control-input-wrapper').children('.shortcode-form-control-dimensions').children('li').children('input');
        input.attr('min', $(id).attr('min'));
        input.attr('max', $(id).attr('max'));
        input.attr('step', $(id).attr('step'));
        // 9.12.5: the preview follows the unit change (the radio is checked right after this handler).
        setTimeout(function () {
            input.first().trigger('change');
        }, 0);
    });
    $(".shortcode-control-type-dimensions input").on("input keyup change", function () {
        $this = $(this);
        if ($this.parent().siblings('.shortcode-form-control-dimension').children('.shortcode-form-link-dimensions').hasClass('link-dimensions-unlink')) {
            if ($this.val() === '') {
                $this.val(0);
            }
            $siblings = $this.parent().siblings('.shortcode-form-control-dimension').children('input');
            $.each($siblings, function (e, o) {
                if ($(this).val() === '') {
                    $(this).val(0);
                }
            });
        } else {
            var value = $this.val();
            $this.parent().siblings('.shortcode-form-control-dimension').children('input').val(value);
        }
        $input = $this;
        $InputID = $input.attr('input-id');
        UNIT = $InputID + '-choices';
        TOP = $InputID + '-top';
        RIGHT = $InputID + '-right';
        BOTTOM = $InputID + '-bottom';
        LEFT = $InputID + '-left';
        if ($input.attr("retundata") !== '' && $input.attr('type') !== 'radio') {

            var $data = JSON.parse($input.attr("retundata"));
            $.each($data, function (el, obj) {
                if (el.indexOf('{{KEY}}') != -1) {
                    el = el.replace(NEWRegExp("{{KEY}}"), $input.attr('name').split('saarsa')[1]);
                }
                var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                var type = $("input[name=\"" + UNIT + "\"]").attr('type');
                if (type === 'hidden') {
                    Cval = obj.replace(NEWRegExp("{{UNIT}}"), $('#' + UNIT).val());
                } else {
                    var Cval = obj.replace(NEWRegExp("{{UNIT}}"), $("input[name=\"" + UNIT + "\"]:checked").val());
                }
                Cval = Cval.replace(NEWRegExp("{{TOP}}"), $('#' + TOP).val());
                Cval = Cval.replace(NEWRegExp("{{RIGHT}}"), $('#' + RIGHT).val());
                Cval = Cval.replace(NEWRegExp("{{BOTTOM}}"), $('#' + BOTTOM).val());
                Cval = Cval.replace(NEWRegExp("{{LEFT}}"), $('#' + LEFT).val());
                if ($input.attr('responsive') === 'tab') {
                    oxiInjectPreviewStyle(cls, Cval, 'tab');
                } else if ($input.attr('responsive') === 'mobile') {
                    oxiInjectPreviewStyle(cls, Cval, 'mobile');
                } else {
                    oxiInjectPreviewStyle(cls, Cval, '');
                }
            });
            if ($input.val() === '') {
                OxiAddonsPreviewDataLoader();
            }
        }

    });
    $(".oxi-addons-gradient-color").each(function (i, v) {
        $(this).coloringPick({
            "show_input": true,
            "theme": "dark",
            'destroy': false,
            change: function (val) {
                $data = [];
                var $This = $(this).children('input');

                var _VALUE = $This.val();
                $id = $This.attr('background');
                $imagecheck = $("#" + $id + "-img").is(":checked");
                $imagesource = $('input[name="' + $id + '-select"]:checked').val();
                $Image = ($imagecheck === true ? ($imagesource === 'media-library' ? $("#" + $id + "-image").val() : $("#" + $id + "-url").val()) : '');
                var wordcount = val.split(/\b[\s,\.-:;]*/).length;
                var limitWord = 23;
                if ($Image === '') {
                    if (wordcount < limitWord) {
                        $BACKGROUND = 'background: ' + _VALUE + ';';
                    } else {
                        $BACKGROUND = ' background:-ms-' + _VALUE + '; background:-webkit-' + _VALUE + '; background:-moz-' + _VALUE + '; background:-o-' + _VALUE + '; background:' + _VALUE + ';';
                    }
                } else {
                    if (wordcount < limitWord) {
                        $BACKGROUND = 'background:linear-gradient(0deg, ' + _VALUE + ' 0%, ' + _VALUE + ' 100%), url(\'' + $Image + '\') ' + $("#" + $id + "-repeat").val() + ' ' + $("#" + $id + "-position").val() + ';';
                    } else {
                        $BACKGROUND = 'background:' + _VALUE + ', url(\'' + $Image + '\' ) ' + $("#" + $id + "-repeat").val() + ' ' + $("#" + $id + "-position-lap").val() + ';';
                    }
                }

                var $data = ($This.attr("retundata") !== '' ? JSON.parse($This.attr("retundata")) : []);
                $.each($data, function (el, obj) {
                    if (el.indexOf('{{KEY}}') != -1) {
                        el = el.replace(NEWRegExp("{{KEY}}"), $This.attr('name').split('saarsa')[1]);
                    }
                    var cls = el.replace(NEWRegExp("{{WRAPPER}}"), WRAPPER);
                    Cval = $BACKGROUND;
                    if ($This.attr('responsive') === 'tab') {
                        oxiInjectPreviewStyle(cls, Cval, 'tab');
                    } else if ($This.attr('responsive') === 'mobile') {
                        oxiInjectPreviewStyle(cls, Cval, 'mobile');
                    } else {
                        oxiInjectPreviewStyle(cls, Cval, '');
                    }
                });
                if (_VALUE === '') {
                    OxiAddonsPreviewDataLoader();
                }
            },
        });
    });
    $('.oxi-admin-icon-selector').iconpicker();
    $('.shortcode-addons-form-conditionize').conditionize();
    $(document.body).on("change", ".shortcode-addons-control-loader  input", function () {
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("change", ".shortcode-addons-control-loader  select", function () {
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("keyup", ".shortcode-addons-control-loader input", function () {
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("keyup", ".shortcode-addons-control-loader textarea", function () {
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("keyup", ".shortcode-addons-control-loader wysiwyg", function () {
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("change", ".shortcode-control-type-icon input", function () {
        OxiAddonsPreviewDataLoader();
    });
    $("#oxi-addons-2-0-color").on("change", function (e) {
        $input = $(this).val();
        // Update iframe preview background color
        var iframe = document.getElementById('oxi-preview-iframe');
        if (iframe && iframe.contentDocument) {
            $(iframe.contentDocument.body).css('background-color', $input);
        }
        // Also update the hidden field for saving
        $("#image-hover-preview-color").val($input);
    });
    if ($('div').hasClass('shortcode-form-repeater-fields-wrapper')) {
        $(".shortcode-form-repeater-fields-wrapper").sortable({
            axis: 'y',
            handle: ".shortcode-form-repeater-controls-title"
        });
    }
    if ($('div').hasClass('shortcode-form-rearrange-fields-wrapper')) {
        $(".shortcode-form-rearrange-fields-wrapper").sortable({
            axis: 'y',
            handle: ".shortcode-form-repeater-controls-title",
            update: function (event, ui) {
                var list_sortable = jQuery(this).sortable('toArray').toString();
                jQuery(jQuery(this).attr('vlid')).val(list_sortable);
            }
        });
    }

    function RepeaterTitle() {
        $(".shortcode-form-repeater-controls-title").each(function (index, value) {
            $patent = $(this).parents('.shortcode-form-repeater-fields');
            $t = $patent.attr('tab-title');
            $value = $patent.find("input").filter('[id$=\'' + $t + '\']').val();
            $(this).html($value);
        });
    }

    $(document.body).on("click", ".shortcode-form-repeater-fields-wrapper .shortcode-form-repeater-controls-remove", function () {
        event.preventDefault();
        $(this).parents('.shortcode-form-repeater-fields').remove();
        $(this).parents('.shortcode-form-repeater-fields-wrapper').trigger('sortupdate');
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("click", ".shortcode-form-repeater-controls-title", function () {
        event.preventDefault();
        RepeaterTitle();
        $(this).parents('.shortcode-form-repeater-fields').toggleClass('shortcode-form-repeater-controls-open');
        OxiAddonsPreviewDataLoader();
    });

    function childRecursive(element, func) {
        func(element);
        var children = element.children();
        if (children.length > 0) {
            children.each(function () {
                childRecursive($(this), func);
            });
        }
    }

    function getNewAttr(str, newNum, REP) {
        return str.replace(REP, 'saarsarep' + newNum);
    }

    function setCloneAttr(element, value, REP) {

        if (element.attr('id') !== undefined) {
            element.attr('id', getNewAttr(element.attr('id'), value, REP));
        }
        if (element.attr('name') !== undefined) {
            element.attr('name', getNewAttr(element.attr('name'), value, REP));
        }
        if (element.attr('for') !== undefined) {
            element.attr('for', getNewAttr(element.attr('for'), value, REP));
        }
        if (element.attr('data-condition') !== undefined) {
            element.attr('data-condition', getNewAttr(element.attr('data-condition'), value, REP));
        }
    }

    $(document.body).on("click", ".shortcode-form-repeater-button", function () {
        event.preventDefault();
        $This = $(this);
        $inputVAL = $This.parent().siblings('.shortcode-control-type-hidden').children().find('input').val(parseInt($This.parent().siblings('.shortcode-control-type-hidden').children().find('input').val()) + 1).val();
        var REP = 'saarsarepidrep';
        var newItem = $('#repeater-' + $This.attr('parent-id') + '-initial-data').children().clone();
        childRecursive(newItem, function (e) {
            setCloneAttr(e, $inputVAL, REP);
        });
        newItem.appendTo($This.parent().siblings('.shortcode-form-repeater-fields-wrapper'));
        $Current = $This.parent().siblings('.shortcode-form-repeater-fields-wrapper').children(':last');
        OxiAddonsPreviewDataLoader();
    });
    $(document.body).on("click", ".shortcode-form-repeater-fields-wrapper .shortcode-form-repeater-controls-duplicate", function () {
        event.preventDefault();
        $patent = $(this).parents('.shortcode-form-repeater-fields');
        var REP = 'saarsa' + $patent.find('*').filter(':input').attr('name').split('saarsa')[1];
        $inputVAL = $patent.parent().siblings('.shortcode-control-type-hidden').children().find('input').val(parseInt($patent.parent().siblings('.shortcode-control-type-hidden').children().find('input').val()) + 1).val();
        var newItem = $patent.clone();
        childRecursive(newItem, function (e) {
            setCloneAttr(e, $inputVAL, REP);
        });
        newItem.insertAfter($patent);
        $(this).parents('.shortcode-form-repeater-fields-wrapper').trigger('sortupdate');
        OxiAddonsPreviewDataLoader();
    });

    /**
     * Sidebar Resize and Collapse Functionality
     * Elementor-style resizable sidebar with custom scrollbar and collapse toggle
     */
    (function() {
        const $sidebar = $('.oxi-addons-settings');
        const $preview = $('.oxi-addons-Preview');
        
        if (!$sidebar.length || !$preview.length) return;

        // Constants
        const MIN_WIDTH = 300;
        const MAX_WIDTH = 600;
        const DEFAULT_WIDTH = 300;
        const STORAGE_KEY_WIDTH = 'oxi_sidebar_width';
        const STORAGE_KEY_COLLAPSED = 'oxi_sidebar_collapsed';

        // Create toggle button (as sibling, not child of sidebar)
        const $toggleBtn = $('<div class="oxi-sidebar-toggle-btn"><i class="fa fa-angle-left"></i></div>');
        $sidebar.after($toggleBtn); // Insert after sidebar, not inside it

        // Create resize handle
        const $resizeHandle = $('<div class="oxi-sidebar-resize-handle"></div>');
        $sidebar.append($resizeHandle);

        // Restore saved width only (sidebar always starts expanded)
        const savedWidth = localStorage.getItem(STORAGE_KEY_WIDTH);

        if (savedWidth) {
            setSidebarWidth(parseInt(savedWidth, 10));
        }

        // Always start with sidebar expanded (no collapsed state restoration)
        // User can manually collapse if needed

        // Resize functionality
        let isResizing = false;
        let startX = 0;
        let startWidth = 0;

        $resizeHandle.on('mousedown', function(e) {
            isResizing = true;
            startX = e.pageX;
            startWidth = $sidebar.width();
            $resizeHandle.addClass('resizing');
            $('body').css('user-select', 'none');
            e.preventDefault();
        });

        $(document).on('mousemove', function(e) {
            if (!isResizing) return;

            const diff = e.pageX - startX;
            const newWidth = Math.min(Math.max(startWidth + diff, MIN_WIDTH), MAX_WIDTH);
            setSidebarWidth(newWidth);
        });

        $(document).on('mouseup', function() {
            if (isResizing) {
                isResizing = false;
                $resizeHandle.removeClass('resizing');
                $('body').css('user-select', '');
                
                // Save to localStorage
                const currentWidth = $sidebar.width();
                localStorage.setItem(STORAGE_KEY_WIDTH, currentWidth);
            }
        });

        // Collapse/Expand functionality
        $toggleBtn.on('click', function() {
            const isCollapsed = $sidebar.hasClass('collapsed');
            
            if (isCollapsed) {
                // Expand
                $sidebar.removeClass('collapsed');
                localStorage.setItem(STORAGE_KEY_COLLAPSED, 'false');
                // Move button to sidebar's right edge
                const currentWidth = $sidebar.width();
                $toggleBtn.css('left', currentWidth + 'px');
            } else {
                // Collapse
                $sidebar.addClass('collapsed');
                localStorage.setItem(STORAGE_KEY_COLLAPSED, 'true');
                // Move button to left edge
                $toggleBtn.css('left', '0');
            }
        });

        // Helper function to set sidebar width
        function setSidebarWidth(width) {
            $sidebar.css('width', width + 'px');
            
            // Inject dynamic CSS with !important to override existing rules
            let dynamicStyle = $('#oxi-sidebar-dynamic-style');
            if (!dynamicStyle.length) {
                dynamicStyle = $('<style id="oxi-sidebar-dynamic-style"></style>');
                $('head').append(dynamicStyle);
            }
            
            const css = `
                .oxi-addons-Preview {
                    width: calc(100% - ${width + 30}px) !important;
                    margin-left: ${width + 30}px !important;
                }
                .oxi-addons-settings.collapsed ~ .oxi-addons-Preview {
                    width: 100% !important;
                    margin-left: 0 !important;
                }
            `;
            dynamicStyle.html(css);
            
            // Update toggle button position
            $toggleBtn.css('left', width + 'px');
        }

        // Prevent resize on collapsed state
        $resizeHandle.on('mousedown', function(e) {
            if ($sidebar.hasClass('collapsed')) {
                e.preventDefault();
                return false;
            }
        });

    })();

})(jQuery);

// ========================================
// Device Button Click Handler
// Syncs Header and Sidebar Device Icons
// ========================================
jQuery(document).ready(function($) {
    // Track if we're programmatically triggering a click to avoid infinite loops
    var preventLoop = false;
    
    // Header device button click
    $(document).on('click', '.oxi-device-btn', function() {
        if (preventLoop) return;
        
        var device = $(this).data('device');
        
        // Always reveal the sidebar device icons by adding the class to form containers
        $('#oxi-addons-form-submit').addClass('shortcode-responsive-switchers-open');
        $('#oxi-template-modal-form').addClass('shortcode-responsive-switchers-open');
        
        // Update header button active state
        $('.oxi-device-btn').removeClass('active');
        $(this).addClass('active');
        
        // Prevent infinite loop, then trigger click on corresponding sidebar button
        // This will execute the existing field-switching logic
        preventLoop = true;
        $('.shortcode-form-responsive-switcher-' + device).trigger('click');
        preventLoop = false;
        
        // Call preview controller to resize iframe
        if (window.PreviewController) {
            PreviewController.switchDevice(device);
        }
        
        // Update preview wrapper if exists
        var $previewWrapper = $('.wpte-preview-wrapper');
        if ($previewWrapper.length) {
            $previewWrapper.attr('data-device', device);
        }
    });
    
    // Sidebar device button click - sync back to header
    $(document).on('click', '.shortcode-form-responsive-switcher', function() {
        if (preventLoop) return;
        
        var device = '';
        if ($(this).hasClass('shortcode-form-responsive-switcher-desktop')) {
            device = 'desktop';
        } else if ($(this).hasClass('shortcode-form-responsive-switcher-tablet')) {
            device = 'tablet';
        } else if ($(this).hasClass('shortcode-form-responsive-switcher-mobile')) {
            device = 'mobile';
        }
        
        if (device) {
            // Sync header button active state
            $('.oxi-device-btn').removeClass('active');
            $('.oxi-device-btn[data-device="' + device + '"]').addClass('active');
            
            // Call preview controller to resize iframe
            if (window.PreviewController) {
                PreviewController.switchDevice(device);
            }
            
            // Update preview wrapper if exists
            var $previewWrapper = $('.wpte-preview-wrapper');
            if ($previewWrapper.length) {
                $previewWrapper.attr('data-device', device);
            }
        }
    });

    // Remove Preloader
    setTimeout(function() {
        $('.oxi-image-hover-editor-preloader').addClass('loaded');
    }, 800);
});
