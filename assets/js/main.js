document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');

  if (menuToggle && nav) {
    menuToggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(isOpen));
    });

    nav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        nav.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  const slides = [
    {
      src: 'assets/images/Compa.jpg',
      alt: 'Estudiantes participando en actividades del Club de Tecnociencias'
    },
    {
      src: 'assets/images/GrupSp1.jpg',
      alt: 'Grupo de participantes en experiencia de robótica educativa'
    },
    {
      src: 'assets/images/ploter.jpg',
      alt: 'Equipo de impresión 3D y tecnología aplicada'
    },
    {
      src: 'assets/images/Joan.jpeg',
      alt: 'Participante en actividad formativa del Club de Tecnociencias'
    }
  ];

  const image = document.getElementById('hero-slider-image');
  const dots = document.querySelectorAll('.dot');
  let currentSlide = 0;

  const renderSlide = (index) => {
    if (!image) return;
    currentSlide = index;
    image.src = slides[index].src;
    image.alt = slides[index].alt;
    dots.forEach((dot, dotIndex) => {
      dot.classList.toggle('active', dotIndex === index);
    });
  };

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => renderSlide(index));
  });

  if (image && dots.length) {
    setInterval(() => {
      const nextIndex = (currentSlide + 1) % slides.length;
      renderSlide(nextIndex);
    }, 4500);
  }

  const year = document.getElementById('current-year');
  if (year) {
    year.textContent = new Date().getFullYear();
  }

  const alertBox = document.getElementById('form-alert');
  const params = new URLSearchParams(window.location.search);
  const status = params.get('status');

  if (alertBox && status) {
    const messages = {
      ok: {
        className: 'alert success',
        text: 'Tu mensaje fue enviado correctamente.'
      },
      invalid: {
        className: 'alert warning',
        text: 'Por favor completa correctamente los campos obligatorios.'
      },
      error: {
        className: 'alert error',
        text: 'No fue posible enviar el mensaje en este momento. Intenta nuevamente.'
      }
    };

    if (messages[status]) {
      alertBox.className = messages[status].className;
      alertBox.textContent = messages[status].text;
    }
  }
});
