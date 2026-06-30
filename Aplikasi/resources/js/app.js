import './bootstrap';
import Swal from 'sweetalert2';
import ModalVideo from 'modal-video';
import 'modal-video/css/modal-video.min.css';

// Inisialisasi modal-video
document.addEventListener('DOMContentLoaded', function() {
    new ModalVideo('.js-video-button');
});


import Swiper from 'swiper';
import 'swiper/swiper-bundle.css';

document.addEventListener('DOMContentLoaded', function() {
    const swiper = new Swiper('.swiper-container', {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
});
