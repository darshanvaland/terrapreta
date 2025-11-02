$(document).ready(function () {
    // Slugify function
    function slugify(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/&/g, '-and-')        // Replace & with 'and'
            .replace(/[\s\W-]+/g, '-')     // Replace spaces, non-word chars with -
            .replace(/^-+|-+$/g, '');      // Trim - from start & end
    }

    let urlChanged = false;

    // Auto-generate slug + meta title     
    $('#product_name').on('keyup change', function () {
        if (!urlChanged) {
            let slug = slugify($(this).val());
            $('#product_url').val(slug); 
            // $('#meta_title').val(slug);
        }
    });

    $('#url').on('input', function () {
        urlChanged = true;
    });

    var imagePath = window.APP_URLS.imagePath;
    // thats for index datatables 
    var table = $('#product_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.getproductdata,
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id' }, 
            { data: 'product_name', name: 'product_name' },
            { data: 'product_url', name: 'product_url' },  
            { 
                data: 'image',
                name: 'image',
                orderable: false,
                searchable: false,
                render: function (data, type, row) { 
                    if (!data) {
                        return '<span class="text-muted">No Image</span>';
                    }

                    // Decode HTML entities like &quot;
                    data = data.replace(/&quot;/g, '"').replace(/&#34;/g, '"');

                    let imageSrc = '';
                    try {
                        const images = JSON.parse(data);
                        if (Array.isArray(images) && images.length > 0) {
                            imageSrc = images[0]; // ✅ only the first image
                        } else {
                            imageSrc = data;
                        }
                    } catch (e) {
                        imageSrc = data; // fallback if it's not JSON
                    }

                    // Remove any leftover quotes
                    imageSrc = imageSrc.replace(/['"]+/g, '');

                    return `
                        <img src="${imagePath}/${imageSrc}" 
                            alt="Product Image" 
                            width="60" height="60" 
                            style="object-fit:cover;border-radius:4px;">
                    `;
                }
            },
            { data: 'product_status', name: 'product_status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // delete products
    $(document).on('click', '.delete_product', function () {
        let id = $(this).data('id');

        var url = window.APP_URLS.deleteproduct.replace(':id' , id);
        if (confirm('Are you sure you want to delete this product?')) {
            $.ajax({
                url: url,  // Make sure your route matches this
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.APP_URLS.csrfToken
                },
                success: function (response) {
                   if(response.result){
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                    }else{ 
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-warning')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                    }
                },
                error: function (xhr) {
                    alert('Something went wrong!');
                }
            });
        }
    });
}); 

document.addEventListener('DOMContentLoaded', function() {
    const keywordCheckboxes = document.querySelectorAll('.keyword-checkbox');
    const selectedkeywordsText = document.getElementById('selectedkeywordsText');
    
    function updateSelectedkeywords() {
        const selected = [];
        keywordCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                selected.push(checkbox.value);
            }
        });
        
        if (selected.length > 0) {
            selectedkeywordsText.textContent = selected.join(', ');
            selectedkeywordsText.classList.remove('text-muted');
            selectedkeywordsText.classList.add('text-primary');
        } else {
            selectedkeywordsText.textContent = 'None';
            selectedkeywordsText.classList.remove('text-primary');
            selectedkeywordsText.classList.add('text-muted');
        }
    }
    
    // Add event listeners
    keywordCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedkeywords);
    });
    
    // Initial update
    updateSelectedkeywords();
    
    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const checkedkeywords = document.querySelectorAll('.keyword-checkbox:checked');
            if (checkedkeywords.length === 0) {
                e.preventDefault();
                alert('Please select at least one keyword.');
                document.querySelector('.keyword-checkbox').focus();
                return false;
            } 
        });
    }
});


document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-img')) {
        // Remove the entire wrapper div
        e.target.closest('.img-wrapper').remove();
    }
});

// Preview newly selected images 
document.getElementById('image').addEventListener('change', function(e) {
    let previewContainer = document.getElementById('preview_images');

    Array.from(e.target.files).forEach(file => {
        let reader = new FileReader();
        reader.onload = function(event) {
            let wrapper = document.createElement('div');
            wrapper.classList.add('img-wrapper');
            wrapper.style.display = 'inline-block';
            wrapper.style.position = 'relative';
            wrapper.style.marginRight = '5px';

            let imgTag = document.createElement('img');
            imgTag.src = event.target.result;
            imgTag.style.maxWidth = '100px';
            imgTag.style.border = '1px solid #ddd';
            imgTag.style.padding = '2px';

            let removeBtn = document.createElement('span');
            removeBtn.innerHTML = '&times;';
            removeBtn.classList.add('remove-img');
            removeBtn.style = `
                position:absolute;
                top:0; right:0;
                background:red;
                color:white;
                border-radius:50%;
                width:18px;
                height:18px;
                text-align:center;
                line-height:18px;
                cursor:pointer;
                font-weight:bold;`;

            wrapper.appendChild(imgTag);
            wrapper.appendChild(removeBtn);
            previewContainer.appendChild(wrapper);
        }
        reader.readAsDataURL(file);
    });
});

let currentPDFUrls = {}; // Store URLs per input to avoid conflicts

function handlePDFPreview(inputId, containerId, frameId) {
    const input = document.getElementById(inputId);
    const container = document.getElementById(containerId);
    const frame = document.getElementById(frameId);

    input.addEventListener('change', function(event) {
        const file = event.target.files[0];

        // Revoke previous URL if exists
        if (currentPDFUrls[inputId]) {
            URL.revokeObjectURL(currentPDFUrls[inputId]);
        }

        if (file && file.type === "application/pdf") {
            currentPDFUrls[inputId] = URL.createObjectURL(file);
            frame.src = currentPDFUrls[inputId];
            container.style.display = 'block';
        } else {
            frame.src = '';
            container.style.display = 'none';
        }
    });
}

// Clean up on page unload
window.addEventListener('unload', function() {
    for (let key in currentPDFUrls) {
        if (currentPDFUrls[key]) {
            URL.revokeObjectURL(currentPDFUrls[key]);
        }
    } 
});

// Initialize handlers for each PDF input
document.addEventListener('DOMContentLoaded', function() {
    handlePDFPreview('brochure_pdf', 'brochurepdfPreviewContainer', 'brochurepdfPreview');
    handlePDFPreview('msds_pdf', 'MSDSpdfPreviewContainer', 'MSDSpdfPreview');
    handlePDFPreview('tds_pdf', 'TDSpdfPreviewContainer', 'TDSpdfPreview');
});
