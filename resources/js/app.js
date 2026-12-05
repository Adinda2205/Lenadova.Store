import './bootstrap';
import 'bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';
import Swal from 'sweetalert2';

window.Swal = Swal;

document.addEventListener('DOMContentLoaded', () => {
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-in-out'
    });
});
