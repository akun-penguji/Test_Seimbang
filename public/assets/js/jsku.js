const generate_token = function(){
    let result = '';
    let characters = '1234567890qwertyuiopasdfghjklzxcvbnmQWERTYUIOPASDFGHJKLZXCVBNM';
    let charlength = characters.length;

    for(let i = 0; i < 5; i++ ) {
        result += characters.charAt(Math.floor(Math.random() * charlength));
    }

    return result;
}

const form = async function () {
    $('form.xform').each(function () {
        let form = $(this);

        form.attr('onsubmit', 'return false');

        form.off('submit').on('submit', async function () {
            Pace.start();

            let action = form.attr('action'),
                method = form.attr('method');
            
            let data = new FormData(this);

            // Disable the submit button and change the text
            let submitButton = form.find('button[type="submit"]');
            let originalButtonText = submitButton.html();
            submitButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" inert></span> Processing...');

            $.each($(this).data(), function (name, value) {
                data.append(name, value);
            });

            form.trigger('xform-submit', [data]);

            try {
                // Perform AJAX request using async/await
                let res = await $.ajax({
                    url: action,
                    type: method,
                    data: data,
                    processData: false,
                    contentType: false
                });

                // Handle success response
                Pace.stop();
                Swal.close();

                // Re-enable the submit button and change the text back
                submitButton.prop('disabled', false).html(originalButtonText);

                let fields = [
                    form.find('input'),
                    form.find('select'),
                    form.find('textarea')
                ];

                for (let i in fields) {
                    fields[i].removeClass('is-invalid');
                    fields[i].parent().find('span.invalid-feedback').remove();
                }

                if (res.status === 'success') {
                    form.trigger('xform-success', [res]);
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message || res.toast,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        if (res.redirect) {
                            Swal.fire({
                                icon: 'info',
                                title: 'Mengalihkan...',
                                html: `
                                <p class="mt-3">Anda akan dialihkan ke halaman lain.</p>
                                <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                `,
                                showConfirmButton: false,
                                timer: 500,
                                willClose: () => {
                                    window.location.href = res.redirect;
                                }
                            });
                        }
                    });
                
                } else if (res.status === 'info') {
                    form.trigger('xform-info', [res]);
                    Swal.fire({
                        icon: 'info',
                        title: 'Info',
                        text: res.message || res.toast,
                        timer: 2000,
                        showConfirmButton: false
                    });
                
                } else if (res.status === 'error') {
                    form.trigger('xform-error', [res]);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res.message || res.toast,
                        timer: 2000,
                        showConfirmButton: false
                    });
                
                } else if (res.status === 'warning') {
                    form.trigger('xform-warning', [res]);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: res.message || res.toast,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }

                if (res.resets) {
                    if (res.resets === 'all') {
                        form.trigger('reset');
                        form.find('label.custom-file-label').html('Choose file');
                    } else {
                        for (let i in res.resets) {
                            let name = res.resets[i];
                            form.find('input[name="'+name+'"]').val('');
                            form.find('select[name="'+name+'"]').val('');
                            form.find('textarea[name="'+name+'"]').html('');
                            form.find('label.custom-file-label').html('');
                        }
                    }
                }

                if (res.errors) {
                    let errorMessage = res.message || 'Please check the form fields for errors.';
                    let focus_first_error_field = true;
                    let errorList = '<ul>';

                    // Bersihkan error sebelumnya untuk mencegah duplikasi
                    form.find('.is-invalid').removeClass('is-invalid');
                    form.find('span.invalid-feedback').remove();

                    // Loop melalui semua error dari response
                    for (let field in res.errors) {
                        let message = res.errors[field][0];
                        errorList += `<li>${message}</li>`;

                        let fields = [
                            form.find('input[name="'+field+'"]'),
                            form.find('select[name="'+field+'"]'),
                            form.find('textarea[name="'+field+'"]')
                        ];

                        for (let i in fields) {
                            if (fields[i].length > 0) {
                                fields[i].addClass('is-invalid');
                                fields[i].parent().append('<span class="invalid-feedback fw-bold">' + message + '</span>');

                                if (focus_first_error_field) {
                                    fields[i].focus();
                                    focus_first_error_field = false;
                                }
                            }
                        }
                    }

                    errorList += '</ul>';

                    // Tampilkan pesan error terperinci menggunakan SweetAlert
                    Swal.fire({
                        icon: 'error',
                        title: 'Form submission error',
                        html: `<div>${errorMessage}</div><div>${errorList}</div>`,
                        showConfirmButton: true,
                        timer: 2000,
                        showConfirmButton: false 
                    });
                }
            } catch (err) {
                // Handle error response
                Pace.stop();
                Swal.close();
                submitButton.prop('disabled', false).html(originalButtonText);
               
                if (err && err.responseJSON && err.responseJSON.errors) {
                    let errorMessage = err.responseJSON.message || 'Please check the form fields for errors.';
                    let focus_first_error_field = true;
                    let errorList = '<ul>';

                    // Bersihkan error sebelumnya untuk mencegah duplikasi
                    form.find('.is-invalid').removeClass('is-invalid');
                    form.find('span.invalid-feedback').remove();

                    // Loop melalui semua error dari response
                    for (let field in err.responseJSON.errors) {
                        let message = err.responseJSON.errors[field][0];
                        errorList += `<li>${message}</li>`;

                        let fields = [
                            form.find('input[name="'+field+'"]'),
                            form.find('select[name="'+field+'"]'),
                            form.find('textarea[name="'+field+'"]')
                        ];

                        for (let i in fields) {
                            if (fields[i].length > 0) {
                                fields[i].addClass('is-invalid');
                                fields[i].parent().append('<span class="invalid-feedback fw-bold">' + message + '</span>');

                                if (focus_first_error_field) {
                                    fields[i].focus();
                                    focus_first_error_field = false;
                                }
                            }
                        }
                    } 

                    errorList += '</ul>';

                    // Tampilkan pesan error terperinci menggunakan SweetAlert
                    Swal.fire({
                        icon: 'error',
                        title: 'Form submission error',
                        html: `<div>${errorMessage}</div><div>${errorList}</div>`,
                        showConfirmButton: true,
                        timer: 2000,
                        showConfirmButton: false 
                    });
                }

                let errorMessage = 'Terjadi kesalahan saat memproses data.';
                if (err.responseJSON) {
                    errorMessage = err.responseJSON.message || errorMessage;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    });
}

const setSelect2Option = function(selectElem, id, text) {
    if (id) {
        let option = new Option(text, id, true, true);
        selectElem.append(option).trigger('change'); // Append option and trigger change
    }
}

function rangeArray(start, end) {
    let range = [];
    for (let i = start; i <= end; i++) {
        range.push(i);
    }

    if (range.length > 5) {
        range.shift(); // Hapus elemen pertama jika panjang lebih dari 5
    }

    return range;
}

const TriggerReset = function(form){
    form.trigger('reset');

    let fields = [
        form.find('input'),
        form.find('select'),
        form.find('textarea')
    ]

    for(i in fields){

        fields[i].removeClass('is-invalid')
        fields[i].parent().find('span.invalid-feedback').remove()
    }
    $('.card-login').removeClass('animate__jello');
}

function formatTanggal(tanggal) {
    if (!tanggal) return '-';
    const date = new Date(tanggal);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}


const xmodal = function(title, content, size = '', tipe = '', footer = ''){

    if (size) {
        // sm, lg, xl, full-width
        size = ' modal-' + size
    }

    if (tipe) {

        tipe = ' bg-' + tipe
    }

    if (footer) {
        footer = '<div class="modal-footer">' + footer + '</div>'
    }

    let
        modal_id = generate_token(),
        modal_label_id = generate_token(),
        modal_el = '    <div class="modal fade" id="' + modal_id + '" tabindex="-1" role="dialog" aria-labelledby="'+
        	modal_label_id+'" inert>'

        modal_el += '       <div class="modal-dialog' + size + '">'
        modal_el += '           <div class="modal-content">'
        modal_el += '               <div class="modal-header d-flex align-items-center modal-colored-header ' + tipe
        	+ '">'

        modal_el += '                   <h4 class="modal-title text-white" id="'+modal_label_id+'">' + title + '</h4>'
        modal_el += '                   <button class="close ml-auto" data-dismiss="modal" inert>x'
        modal_el += '                   </button>'
        modal_el += '               </div>'
        modal_el += '               <div class="modal-body">'
        modal_el += '                   ' + content
        modal_el += '               </div>' + footer
        modal_el += '           </div>'
        modal_el += '       </div>'
        modal_el += '   </div>'

    $('body').append(modal_el)

    let modal = $('div#' + modal_id)

    return modal
}

const confirm = function(
	confirm_action,
	color = 'info',
	title = 'Perhatian',
	message = 'Aksi ini membutuhkan tanggapan, Apakah anda yakin?',
	button_ok_title = 'Lanjutkan',
	button_cancel_title = 'Batalkan'){

	let modal_confirm = xmodal(
        '<i class="ti-info-alt"></i> ' + title,
        '<h4>' + message + '</h4>',
        'lg',
        color,
        '<button class="btn text-white waves-effect waves-light btn-' + color + '"' +
        'id="confirm_action_trigger">' +
        '<i class="ti-check"></i> ' + button_ok_title +
        '</button>' +
        '<button type="button"' +
        'class="btn waves-effect waves-light btn-secondary"' +
        'data-dismiss="modal">' +
        '<i class="ti-close"></i> ' + button_cancel_title +
        '</button>'
    )

    modal_confirm.on('show.bs.modal', function(){

    	modal_confirm.off('hidden.bs.modal')

    	if ($('body').hasClass('modal-open')){
    		modal_confirm.on('hidden.bs.modal', function(){
		        $('body').addClass('modal-open')
		    })
    	}
    })

    modal_confirm.on('hidden.bs.modal', function(){

        modal_confirm.remove()

    }).on('shown.bs.modal', function(){

        $('button#confirm_action_trigger').off('click').click(function(){
        	confirm_action()
            modal_confirm.modal('hide')
        })

    }).modal('show')
}

const currency_id = {
    symbol: '',
    separator: '.',
    decimal: ',',
    precision: 2,
    negativePattern: `(!#)`
}

const decimal_format = function(foo){

	return foo.replace(/\./g, '').replace(/\,/g, '.')
}

const pembagian = function(pembilang, penyebut, def = 0) {
    if (penyebut == 0) {
        return def;
    } else {
        return pembilang / penyebut;
    }
}

const money = function(foo){
	return currency(parseFloat(foo), currency_id).format()
}

const money_obj = function(foo){
	return currency(parseFloat(foo), currency_id)
}

const generateColor = function(index){
    const colors = [
        "#BE185D", "#4F46E5", "#0284C7", "#0891B2", "#7C3AED", "#C2410C",
        "#EF4444", "#F59E0B", "#7c4e04", "#10B981", "#8B5CF6", "#EC4899",
        "#6366F1", "#F97316", "#14B8A6", "#84CC16", "#EAB308", "#F43F5E",
        "#0EA5E9", "#22C55E", "#A855F7", "#D946EF", "#FB7185", "#FDA4AF",
        "#FDE047", "#A3E635", "#34D399", "#38BDF8", "#818CF8", "#C084FC",
        "#F472B6", "#2DD4BF", "#FBBF24", "#A78BFA", "#4ADE80", "#60A5FA",
        "#FB923C", "#C026D3", "#06B6D4", "#059669", "#CA8A04", "#DC2626",
        "#DB2777", "#9333EA", "#2563EB", "#16A34A", "#65A30D", "#D97706",
        "#166534", "#B91C1C", "#991B1B", "#6B21A8", "#B45309", "#15803D",
        "#1D4ED8", "#4338CA", "#EA580C", "#047857", "#0369A1", "#86198F",
        "#B10DC9", "#FF4136", "#FF851B", "#FFDC00", "#01FF70", "#2ECC40",
        "#0074D9", "#7FDBFF", "#39CCCC", "#3D9970", "#85144B", "#F012BE",
        "#001F3F", "#AAAAAA", "#DDDDDD", "#111111", "#FF6B6B", "#FF8E72",
        "#FFB35B", "#FFD93D", "#6EE7B7", "#22D3EE", "#A5B4FC", "#D8B4FE",
        "#FDA4AF", "#94A3B8", "#64748B", "#475569", "#334155", "#1E293B",
        "#0F172A", "#FAFAFA", "#F4F4F5", "#E4E4E7", "#D4D4D8", "#A1A1AA",
        "#71717A", "#52525B", "#3F3F46", "#27272A"
      ];
      
	return colors[index % colors.length];
}

const generateColorAlternatif = function(index){
    const colors = [
        "#FB923C", "#C026D3", "#06B6D4", "#059669", "#CA8A04", "#DC2626",
        "#1D4ED8", "#4338CA", "#EA580C", "#047857", "#0369A1", "#86198F",
        "#EF4444", "#F59E0B", "#7c4e04", "#10B981", "#8B5CF6", "#EC4899",
        "#BE185D", "#4F46E5", "#0284C7", "#0891B2", "#7C3AED", "#C2410C",
        "#DB2777", "#9333EA", "#2563EB", "#16A34A", "#65A30D", "#D97706",
        "#166534", "#B91C1C", "#991B1B", "#6B21A8", "#B45309", "#15803D",
        "#B10DC9", "#FF4136", "#FF851B", "#FFDC00", "#01FF70", "#2ECC40",
        "#0074D9", "#7FDBFF", "#39CCCC", "#3D9970", "#85144B", "#F012BE",
        "#001F3F", "#AAAAAA", "#DDDDDD", "#111111", "#FF6B6B", "#FF8E72",
        "#FFB35B", "#FFD93D", "#6EE7B7", "#22D3EE", "#A5B4FC", "#D8B4FE",
        "#FDA4AF", "#94A3B8", "#64748B", "#475569", "#334155", "#1E293B",
        "#0F172A", "#FAFAFA", "#F4F4F5", "#E4E4E7", "#D4D4D8", "#A1A1AA",
        "#71717A", "#52525B", "#3F3F46", "#27272A",
        "#6366F1", "#F97316", "#14B8A6", "#84CC16", "#EAB308", "#F43F5E",
        "#0EA5E9", "#22C55E", "#A855F7", "#D946EF", "#FB7185", "#FDA4AF",
        "#FDE047", "#A3E635", "#34D399", "#38BDF8", "#818CF8", "#C084FC",
        "#F472B6", "#2DD4BF", "#FBBF24", "#A78BFA", "#4ADE80", "#60A5FA",
      ];
      
	return colors[index % colors.length];
}

const numberFormat = (number, decimals, dec_point, thousands_sep) => {
    number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = typeof thousands_sep === 'undefined' ? ',' : thousands_sep,
        dec = typeof dec_point === 'undefined' ? '.' : dec_point,
        s = '',
        toFixedFix = function (n, prec) {
            var k = Math.pow(10, prec);
            return '' + Math.round(n * k) / k;
        };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
};


$(function(){
    form()
})
