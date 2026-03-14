// var base_url = $("#base_url").val();
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

function handleServerError(formName, errors) {
    $("form[name='" + formName + "']")
        .find(".text-danger.serverside_error")
        .remove();
    $.each(errors, function (field, messages) {
        var $input = $("form[name='" + formName + "']").find(
            "[name='" + field + "']"
        );
        $.each(messages, function (index, message) {
            $input.after(
                '<span class="text-danger serverside_error">' +
                    message +
                    "</span>"
            );
        });
    });
}

$(".toggle-password").on("click", function () {
    const $icon = $(this);
    const $input = $icon.siblings("input");

    const isHidden = $input.attr("type") === "password";
    $input.attr("type", isHidden ? "text" : "password");

    // Set the correct icon
    if (isHidden) {
        $icon.removeClass("fa-eye").addClass("fa-eye-slash");
    } else {
        $icon.removeClass("fa-eye-slash").addClass("fa-eye");
    }
});

$(document).on("change", ".changestatus", function () {
    var $this = $(this);
    var previousStatus = $this.prop("checked");
    var datastatus = $this.is(":checked") ? "unblock" : "block";
    var dataId = $this.data("id");
    var datatable = $this.data("datatable");
    var text = $this.data("text");
    Swal.fire({
        title: "Are you sure?",
        text: "It will be " + datastatus + " " + text + " !",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        allowOutsideClick: false,
        confirmButtonText: "Yes, " + datastatus + " it!",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: STATUS_UPDATE_ROUTE,
                type: "POST",
                data: {
                    dataId: dataId,
                    datastatus: datastatus,
                },
                success: function (response) {
                    if (response.status) {
                        if (response.type == 1) {
                            Swal.fire("Unblock!", response.msg, "success");
                        } else {
                            Swal.fire("Block", response.msg, "success");
                        }
                    } else {
                        Swal.fire("Oops !", response.msg, "error");
                        if (previousStatus == false) {
                            $this.prop("checked", true);
                        } else {
                            $this.prop("checked", false);
                        }
                    }
                    $("#" + datatable)
                        .DataTable()
                        .ajax.reload();
                },
                error: function (xhr, status, error) {
                    Swal.fire(
                        "Error",
                        "Status process encountered an error. Your file is safe :)",
                        "error"
                    );
                },
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            if (previousStatus == false) {
                $this.prop("checked", true);
            } else {
                $this.prop("checked", false);
            }
        }
    });
});

$(document).on("click", ".delete_btn", function () {
    var dataId = $(this).data("id");
    var datatable = $(this).data("datatable");
    var url = $(this).data("url");
    var text = $(this).data("text");
    // var ajax_type = $(this).data("method") ?? "POST";
    Swal.fire({
        title: "Are you sure?",
        text: "you want to permanently delete this " + text + " ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
        allowOutsideClick: false,
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: "POST",
                data: { dataId: dataId },
                success: function (response) {
                    if (response.status == "success") {
                        Swal.fire("Deleted!", response.msg, "success");
                    } else {
                        Swal.fire(
                            "Error",
                            "Deletion failed. Your file is safe",
                            "error"
                        );
                    }
                    $("#" + datatable)
                        .DataTable()
                        .ajax.reload();
                },
                error: function (xhr, status, error) {
                    Swal.fire(
                        "Error",
                        "Deletion process encountered an error. Your file is safe :)",
                        "error"
                    );
                },
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
        }
    });
});

$(".previewable").each(function () {
    const $input = $(this);
    const canvasId = $input.data("preview-canvas");
    const oldPreview = $input.data("old-preview");
    const canvas = document.getElementById(canvasId);
    const ctx = canvas?.getContext("2d");

    // Load old preview if available
    if (oldPreview && ctx) {
        const img = new Image();
        img.onload = function () {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            drawScaledImage(ctx, canvas, img);
        };
        img.src = oldPreview;
    }

    // On new file selection
    $input.on("change", function (e) {
        const file = e.target.files[0];
        if (!file || !ctx) return;

        const reader = new FileReader();
        reader.onload = function (evt) {
            const img = new Image();
            img.onload = function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                drawScaledImage(ctx, canvas, img);
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    });
});

// Reusable drawing logic
function drawScaledImage(ctx, canvas, img) {
    const scale = Math.min(
        canvas.width / img.width,
        canvas.height / img.height
    );
    const x = (canvas.width - img.width * scale) / 2;
    const y = (canvas.height - img.height * scale) / 2;
    ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
}

$(document).on("click", ".cancel-btn", function () {
    const $form = $(this).closest("form");
    if ($form.length === 0) {
        console.warn("No form found for cancel button.");
        return;
    }

    // Reset the form
    $form[0].reset();

    // Clear canvas previews
    $form.find("canvas").each(function () {
        const ctx = this.getContext("2d");
        ctx.clearRect(0, 0, this.width, this.height);
    });
});

// ===========================
// DYNAMIC IMAGE PREVIEW
// ===========================
$(document).on("change", ".img-input", function () {
    const file = this.files[0];
    const type = $(this).data("type");

    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        const canvas = document.querySelector(
            `.img-canvas[data-type="${type}"]`
        );
        if (!canvas) return;

        const ctx = canvas.getContext("2d");
        const img = new Image();

        img.onload = function () {
            const width = (canvas.width = 200);
            const height = (canvas.height = 150);
            ctx.clearRect(0, 0, width, height);

            const scale = Math.min(width / img.width, height / img.height);
            const x = (width - img.width * scale) / 2;
            const y = (height - img.height * scale) / 2;

            ctx.drawImage(img, x, y, img.width * scale, img.height * scale);

            // Show remove button
            $(`.remove-image-wrapper[data-type="${type}"]`).show();
        };

        img.src = e.target.result;
    };

    reader.readAsDataURL(file);
});

// ===========================
// CLEAR CANVAS (Reusable)
// ===========================
function clearDynamicCanvas(type) {
    const canvas = document.querySelector(`.img-canvas[data-type="${type}"]`);
    if (canvas) {
        const ctx = canvas.getContext("2d");
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
}

// ===========================
// DYNAMIC IMAGE REMOVE
// ===========================
$(document).on("click", ".remove-image", function () {
    const type = $(this).data("type");

    // Clear input
    $(`.img-input[data-type="${type}"]`).val("");

    // Clear preview canvas
    clearDynamicCanvas(type);

    // Hide remove button
    $(`.remove-image-wrapper[data-type="${type}"]`).hide();
});

/**
 * Initialize CKEditor 5 Super Build
 * @param {string} elementId - textarea ID
 */
// function initCkEditor(elementId) {
//     if (!document.getElementById(elementId)) {
//         console.warn("CKEditor target not found:", elementId);
//         return;
//     }

//     CKEDITOR.ClassicEditor.create(document.getElementById(elementId), {
//         toolbar: {
//             items: [
//                 "findAndReplace",
//                 "selectAll",
//                 "|",
//                 "heading",
//                 "|",
//                 "bold",
//                 "italic",
//                 "strikethrough",
//                 "underline",
//                 "code",
//                 "subscript",
//                 "superscript",
//                 "removeFormat",
//                 "|",
//                 "bulletedList",
//                 "numberedList",
//                 "todoList",
//                 "|",
//                 "outdent",
//                 "indent",
//                 "|",
//                 "undo",
//                 "redo",
//                 "-",
//                 "fontSize",
//                 "fontFamily",
//                 "fontColor",
//                 "fontBackgroundColor",
//                 "highlight",
//                 "|",
//                 "alignment",
//                 "|",
//                 "link",
//                 "blockQuote",
//                 "insertTable",
//                 "mediaEmbed",
//                 "codeBlock",
//                 "htmlEmbed",
//                 "|",
//                 "specialCharacters",
//                 "horizontalLine",
//                 "pageBreak",
//                 "|",
//                 "sourceEditing",
//             ],
//             shouldNotGroupWhenFull: true,
//         },

//         list: {
//             properties: { styles: true, startIndex: true, reversed: true },
//         },

//         heading: {
//             options: [
//                 { model: "paragraph", title: "Paragraph" },
//                 { model: "heading1", view: "h1", title: "Heading 1" },
//                 { model: "heading2", view: "h2", title: "Heading 2" },
//                 { model: "heading3", view: "h3", title: "Heading 3" },
//                 { model: "heading4", view: "h4", title: "Heading 4" },
//             ],
//         },

//         fontFamily: {
//             options: [
//                 "default",
//                 "Arial, Helvetica, sans-serif",
//                 "Georgia, serif",
//                 "Courier New, Courier, monospace",
//             ],
//             supportAllValues: true,
//         },

//         fontSize: {
//             options: [10, 12, 14, "default", 18, 20, 22],
//             supportAllValues: true,
//         },

//         htmlSupport: {
//             allow: [
//                 {
//                     name: /.*/,
//                     attributes: true,
//                     classes: true,
//                     styles: true,
//                 },
//             ],
//         },

//         htmlEmbed: { showPreviews: true },

//         link: {
//             decorators: {
//                 addTargetToExternalLinks: true,
//                 defaultProtocol: "https://",
//             },
//         },

//         removePlugins: [
//             "AIAssistant",
//             "CKBox",
//             "CKFinder",
//             "EasyImage",
//             "RealTimeCollaborativeComments",
//             "RealTimeCollaborativeTrackChanges",
//             "RealTimeCollaborativeRevisionHistory",
//             "PresenceList",
//             "Comments",
//             "TrackChanges",
//             "TrackChangesData",
//             "RevisionHistory",
//             "Pagination",
//             "WProofreader",
//             "MathType",
//             "SlashCommand",
//             "Template",
//             "DocumentOutline",
//             "FormatPainter",
//             "TableOfContents",
//             "PasteFromOfficeEnhanced",
//         ],
//     }).catch((error) => console.error(error));
// }

function initCkEditor(elementId) {
    if (!document.getElementById(elementId)) {
        console.warn("CKEditor target not found:", elementId);
        return;
    }

    CKEDITOR.ClassicEditor.create(document.getElementById(elementId), {
        toolbar: {
            items: [
                "findAndReplace",
                "selectAll",
                "|",
                "heading",
                "|",
                "bold",
                "italic",
                "strikethrough",
                "underline",
                "code",
                "subscript",
                "superscript",
                "removeFormat",
                "|",
                "bulletedList",
                "numberedList",
                "todoList",
                "|",
                "outdent",
                "indent",
                "|",
                "undo",
                "redo",
                "-",
                "fontSize",
                "fontFamily",
                "fontColor",
                "fontBackgroundColor",
                "highlight",
                "|",
                "alignment",
                "|",
                "link",
                // ✅ IMAGE BUTTON
                // "insertImage",
                "blockQuote",
                "imageUpload",
                "insertTable",
                "mediaEmbed",
                "codeBlock",
                "htmlEmbed",
                "|",
                "specialCharacters",
                "horizontalLine",
                "pageBreak",
                "|",
                "sourceEditing",
            ],
            shouldNotGroupWhenFull: true,
        },

        // toolbar: {
        //     items: [
        //         "heading",
        //         "|",
        //         "bold",
        //         "italic",
        //         "underline",
        //         "|",
        //         "bulletedList",
        //         "numberedList",
        //         "|",
        //         "link",
        //         "imageUpload",
        //         "insertTable",
        //         "|",
        //         "undo",
        //         "redo",
        //         "|",
        //         "sourceEditing",
        //     ],
        // },

        image: {
            toolbar: [
                "imageTextAlternative",
                "toggleImageCaption",
                "|",
                "imageStyle:inline",
                "imageStyle:block",
                "imageStyle:side",
                "|",
                "resizeImage",
            ],
            styles: ["inline", "block", "side"],
            resizeOptions: [
                {
                    name: "resizeImage:original",
                    label: "Original",
                    value: null,
                },
                {
                    name: "resizeImage:50",
                    label: "50%",
                    value: "50",
                },
                {
                    name: "resizeImage:75",
                    label: "75%",
                    value: "75",
                },
            ],
            resizeUnit: "%",
        },

        simpleUpload: {
            uploadUrl: "/admin/ckeditor/upload", // 🔥 Laravel route
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute("content"),
            },
        },

        list: {
            properties: { styles: true, startIndex: true, reversed: true },
        },

        heading: {
            options: [
                { model: "paragraph", title: "Paragraph" },
                { model: "heading1", view: "h1", title: "Heading 1" },
                { model: "heading2", view: "h2", title: "Heading 2" },
                { model: "heading3", view: "h3", title: "Heading 3" },
                { model: "heading4", view: "h4", title: "Heading 4" },
            ],
        },

        fontFamily: {
            options: [
                "default",
                "Arial, Helvetica, sans-serif",
                "Georgia, serif",
                "Courier New, Courier, monospace",
            ],
            supportAllValues: true,
        },

        fontSize: {
            options: [10, 12, 14, "default", 18, 20, 22],
            supportAllValues: true,
        },

        htmlSupport: {
            allow: [
                {
                    name: /.*/,
                    attributes: true,
                    classes: true,
                    styles: true,
                },
            ],
        },

        htmlEmbed: { showPreviews: true },

        link: {
            decorators: {
                addTargetToExternalLinks: true,
                defaultProtocol: "https://",
            },
        },

        removePlugins: [
            "AIAssistant",
            "CKBox",
            "imageUpload",
            "EasyImage",
            "RealTimeCollaborativeComments",
            "RealTimeCollaborativeTrackChanges",
            "RealTimeCollaborativeRevisionHistory",
            "PresenceList",
            "Comments",
            "TrackChanges",
            "TrackChangesData",
            "RevisionHistory",
            "Pagination",
            "WProofreader",
            "MathType",
            "SlashCommand",
            "Template",
            "DocumentOutline",
            "FormatPainter",
            "TableOfContents",
            "PasteFromOfficeEnhanced",
        ],
    }).catch(console.error);
}
