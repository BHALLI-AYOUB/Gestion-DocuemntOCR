import 'datatables.net-dt/css/dataTables.dataTables.css'; // ✅ correct
 // ✅ correct
import 'datatables.net-dt';
import 'datatables.net';
import Swal from 'sweetalert2';
window.Swal = Swal;

import $ from 'jquery';
import attachSelect2 from 'select2';
import 'select2/dist/css/select2.min.css';
window.$ = $;
window.jQuery = $;
attachSelect2(window, $);

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;


$('#offcanvasNavbar').on('show.bs.offcanvas', function () {
    $('.menu-label svg').addClass('open');
});

$('#offcanvasNavbar').on('hide.bs.offcanvas', function () {
    $('.menu-label svg').removeClass('open');
});

var timeoutId;

function showErrorAlert(message) {
    $('#errorMessage').text(message);

    $('#dynamicErrorAlert').show().addClass('slideInFromRight');

    // Clear previous timeout if exists
    clearTimeout(timeoutId);

    // Set a timeout to hide the alert after 4 seconds
    timeoutId = setTimeout(function () {
        $('#dynamicErrorAlert').removeClass('slideInFromRight');
        $('#dynamicErrorAlert').addClass('slideOutToRight');
        setTimeout(function () {
            $('#dynamicErrorAlert').hide().removeClass('slideOutToRight');
        }, 500); // Adjust duration as needed
    }, 4000); // Adjust duration as needed
}
document.addEventListener('DOMContentLoaded', function() {
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
    var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl)
    })
});
function showSuccessAlert(message) {
    $('#successMessage').text(message);
    $('#dynamicSuccessAlert').show().addClass('slideInFromRight');

    // Set a timeout to hide the success alert after 3 seconds
    setTimeout(function () {
        $('#dynamicSuccessAlert').removeClass('slideInFromRight').addClass('slideOutToRight');
        setTimeout(function () {
            $('#dynamicSuccessAlert').hide().removeClass('slideOutToRight');
        }, 500); // Adjust duration as needed
    }, 3000); // Adjust duration as needed
}

// Check for errors and display dynamic alert if present
$(document).ready(function () {
	$('.pop-refus').hover(function () {
        var content = $(this).data('bs-content');
        var popover = $('<div class="popover-content">' + content + '</div>');
        popover.appendTo('body').css({
            top: $(this).offset().top - popover.outerHeight(),
            left: $(this).offset().left
        }).show();
    }, function () {
        $('.popover-content').remove();
    });
    
    let errorSpan = document.getElementById("errorMessage");
    let successSpan = document.getElementById("successMessage");

    if (errorSpan?.textContent.trim()) {
        showErrorAlert(errorSpan.textContent);
    }
    if (successSpan?.textContent.trim()) {
        showSuccessAlert(successSpan.textContent);
    }

});
