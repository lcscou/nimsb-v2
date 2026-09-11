(function ($) {
  $(document).ready(function () {
    const isLocal =
      window.location.hostname === "nimsb.local" ||
      window.location.hostname === "localhost";
    const preloader = document.querySelector(".unl-preloader");

    if (preloader) {
      const minVisibleMs = 600;
      const preloaderStartAt = Date.now();

      const hidePreloader = () => {
        if (preloader.classList.contains("is-hidden")) {
          return;
        }

        const elapsed = Date.now() - preloaderStartAt;
        const waitTime = Math.max(0, minVisibleMs - elapsed);

        window.setTimeout(() => {
          preloader.classList.add("is-hidden");
          preloader.setAttribute("aria-hidden", "true");

          window.setTimeout(() => {
            preloader.remove();
          }, 500);
        }, waitTime);
      };

      if (!isLocal) {
        window.addEventListener("load", hidePreloader, { once: true });
        window.setTimeout(hidePreloader, 5000);
      } else {
        hidePreloader();
      }
    }

    // Pick random number between 1–8
    function getRandomPattern() {
      return Math.floor(Math.random() * 8) + 1;
    }

    // sobe a árvore até encontrar um nó que contenha .popup--team .team-member__data
    function findContainerWithFullBio(el) {
      let cur = el;
      while (cur && cur !== document.documentElement) {
        if (
          cur.querySelector &&
          cur.querySelector(".popup--team .team-member__data")
        ) {
          return cur;
        }
        cur = cur.parentElement;
      }
      return null;
    }

    function applyRandomPatternForOpener(openerEl) {
      const container = findContainerWithFullBio(openerEl);
      if (!container) return; // nada encontrado
      const dataEl = container.querySelector(".popup--team .team-member__data");
      if (!dataEl) return;
      const num = getRandomPattern();
      dataEl.style.setProperty(
        "--pattern-img",
        `url(/wp-content/uploads/2025/09/popup-${num}.svg)`,
      );
    }

    // anexa listeners só aos "openers" — ignora os que estão dentro do full-bio (p.ex. botões de fechar)
    document.querySelectorAll(".js-team-member-popup").forEach((member) => {
      if (member.closest(".popup--team")) return; // pula os que estão dentro do popup
      member.addEventListener("click", () => {
        applyRandomPatternForOpener(member);
      });
    });

    // Accordions
    function setAccordionPanelState(panel, isOpen) {
      const accordion = panel && panel.previousElementSibling;
      if (!panel || !accordion || !panel.classList.contains("panel")) {
        return;
      }

      accordion.classList.toggle("active", isOpen);
      panel.classList.toggle("active", isOpen);
      panel.style.maxHeight = isOpen ? panel.scrollHeight + "px" : "0px";
      panel.style.height = isOpen ? panel.scrollHeight + "px" : "0px";
      panel.style.overflow = "hidden";
    }

    const acc = document.getElementsByClassName("accordion");
    for (let i = 0; i < acc.length; i++) {
      acc[i].addEventListener("click", function () {
        const panel = this.nextElementSibling;
        if (!panel || !panel.classList.contains("panel")) {
          return;
        }

        const isOpen = !panel.classList.contains("active");
        setAccordionPanelState(panel, isOpen);
      });
    }

    $(".accordion-open").on("click", function () {
      $(".accordion").each(function () {
        const panel = this.nextElementSibling;
        if (panel && panel.classList.contains("panel")) {
          setAccordionPanelState(panel, true);
        }
      });
    });

    $(".accordion-close").on("click", function () {
      $(".accordion").each(function () {
        const panel = this.nextElementSibling;
        if (panel && panel.classList.contains("panel")) {
          setAccordionPanelState(panel, false);
        }
      });
    });

    $(".btn-positions").on("click", function () {
      let option = $(this).attr("id");

      $(".btn-positions").removeClass("active");
      $(this).addClass("active");
      $(".panel-positions").addClass("d-none");
      const targetPanel = document.querySelector(
        '.panel-positions[option="' + option + '"]',
      );
      if (targetPanel) {
        targetPanel.classList.remove("d-none");
        if (typeof window.updateOverlayScrollbars === "function") {
          window.updateOverlayScrollbars(targetPanel);
        }
      }
    });

    // //Body top
    // $("body").css("padding-top", $("#masthead").height());
    // $("html").css("scroll-padding-top", $("#masthead").height());

    //Border menu
    if ($("body").hasClass("home")) {
      let line = '<span class="line"></span>';
      $(".widget_text").prepend(line);
    }

    // Bullets
    let numItems = $(".numbers-bullets li").length;
    if (numItems) {
      $(".numbers-bullets li").each(function (index) {
        let totalIndex = index + 1;
        $(this).closest(".col-12").addClass("styled-numbers");
        $(this).prepend(`
                    <span class="number-circle">${totalIndex}</span>
                `);
      });
    }

    // People
    $(".title-team").on("click", function () {
      $(".person").css("display", "block");
    });

    $(".article-col-relation:not(.not_click)").on("click", function () {
      let image = $(this).children().children("img").clone();
      let content = $(this).children().children(".content-col-inner").clone();
      $(".inner-popup .image").html(image);
      $(".inner-popup .content-text").html(content);
      $(".popup").removeClass("d-none");
      $(".popup .content-person").removeClass("d-none");
    });

    $(".close-popup").on("click", function () {
      $(".popup").addClass("d-none");
    });

    //Parallax
    var images = document.getElementsByClassName("row-bg");
    new simpleParallax(images, {
      // delay: 0,
      orientation: "down",
      scale: 2.5,
      overflow: true,
      // customContainer: '.container-quote',
      // customWrapper: '.wrapper'
    });

    //Flickity
    $(".container-fluid-slider").flickity({
      adaptiveHeight: true,
      cellSelector: ".slider",
      cellAlign: "left",
      contain: true,
      prevNextButtons: true,
      // autoPlay: 2500,
      autoPlay: false,
      fade: true,
      selectedAttraction: 0.2,
      friction: 1,
      pageDots: true,
      imagesLoaded: true,
      bgLazyLoad: true,
    });

    $(".container-fluid-slider .slide-list").flickity({
      // cellSelector: '.slider',
      cellAlign: "left",
      contain: true,
      prevNextButtons: true,
      // autoPlay: true,
      pageDots: false,
      groupCells: true,
      fade: true,
      adaptiveHeight: true,
    });

    $(".slide-container").flickity({
      cellSelector: ".slider",
      cellAlign: "left",
      contain: true,
      prevNextButtons: false,
      autoPlay: true,
      fade: true,
    });

    //Timeline
    $(".slider-timeline").flickity({
      cellAlign: "left",
      contain: false,
      pageDots: false,
    });

    //Single news related slider
    $(".single-news-related__slider").flickity({
      cellSelector: ".single-news-related__cell",
      cellAlign: "left",
      contain: true,
      prevNextButtons: true,
      pageDots: false,
      groupCells: true,
    });

    //Slider image
    $(".container-fluid-slider .flickity-page-dots").addClass(
      "container mx-auto",
    );

    //Equal Height
    // $('.list-posts .content-box').equalHeight();
    $(
      ".post-list.vertical-list > .inner-radius > .content-box > .inner-content",
    ).equalHeight();
    $(
      ".post-list:not(.eventos):not(.vertical-list) > .inner-radius > .content-box",
    ).equalHeight();

    //Banner slider
    $(".container-fluid-slider .row.slider").on("click", function () {
      $link = $(this).attr("link_slide");
      window.location.href = $link;
    });

    //Menu Scroll
    // $(window).scroll(function () {
    //   var scroll = $(window).scrollTop();

    //   if (scroll >= 50) {
    //     $(".site-header").addClass("fixed-header");
    //   } else {
    //     $(".site-header").removeClass("fixed-header");
    //   }
    // });

    //Counter Numbers

    $(".row.numbers").on("inview", function (event, visible) {
      if (visible == true) {
        const counters = document.querySelectorAll(".s-number");
        const speed = 200;

        counters.forEach((counter) => {
          const animate = () => {
            const value = +counter.getAttribute("akhi");
            const data = +counter.innerText;

            const time = value / speed;
            if (data < value) {
              counter.innerText = Math.ceil(data + time);
              setTimeout(animate, 1);
            } else {
              counter.innerText = value;
            }
          };

          animate();
        });
      }
    });

    //Menu Secundary
    // if (!$('body').hasClass("home")) {
    //     if ($('#primary-menu > li').hasClass('current-menu-parent')) {
    //         $('.secundary-menu').html($('#primary-menu > li.current-menu-parent').children('.sub-menu'));
    //     } else if ($('#primary-menu > li').hasClass('current-page-ancestor')) {
    //         $('.secundary-menu').html($('#primary-menu > li.current-page-ancestor').children('.sub-menu'));
    //     }

    //     $('.menu-item-has-children > a').on('click', function () {
    //         let link;
    //         if($(this).siblings().length > 0) {
    //             console.log($(this).parent().children('ul.sub-menu').children('li:first-child').children('a'));
    //             link = $(this).parent().children('ul.sub-menu').children('li:first-child').children('a').attr('href');
    //         }else{
    //             link = $('.secundary-menu').children('ul.sub-menu').children('li:first-child').children('a').attr('href');

    //         }
    //         window.location.href = link;
    //     });
    // }

    //Anchors
    // const anchors = document.querySelectorAll(".anchor[id]");
    // anchors.forEach((anchor) => {
    //   let id = anchor.getAttribute("id");
    //   let title = anchor
    //     .getElementsByClassName("title-g-medium")
    //     .item(0).innerHTML;
    //   let html =
    //     '<a class="link py-2 px-3 mx-2 radius-25 d-block mb-2 text-center border border-green text-decoration-none c-green" href="#' +
    //     id +
    //     '">' +
    //     title +
    //     "</a>";
    //   $(".anchors").append(html);
    // });

    // Back to top button
    const backToTopButton = document.querySelector(".js-back-to-top");
    if (backToTopButton) {
      const updateBackToTopVisibility = () => {
        const shouldShow = window.scrollY > 320;
        backToTopButton.hidden = !shouldShow;
        backToTopButton.classList.toggle("is-visible", shouldShow);
      };

      updateBackToTopVisibility();
      window.addEventListener("scroll", updateBackToTopVisibility, {
        passive: true,
      });

      backToTopButton.addEventListener("click", () => {
        const reduceMotion = window.matchMedia(
          "(prefers-reduced-motion: reduce)",
        ).matches;

        window.scrollTo({
          top: 0,
          behavior: reduceMotion ? "auto" : "smooth",
        });
      });
    }

    // // request JSON:

    // function faz_me_divs(dados_em_json) {
    //     let novidades_innovation = '';
    //     dados_em_json.forEach(element => {
    //         let data_timestamp = Date.parse(element.date);
    //         // console.log("data_timestamp: ", data_timestamp);
    //         novidades_innovation += '<div id="timestamp_' + data_timestamp + '"class="uma_noticia div_com_id_' + element.id + '" data-url="' + element.guid.rendered + '">';
    //         novidades_innovation += '<div class="imagem_noticia_json">';
    //         novidades_innovation += '<img src="' + element._embedded['wp:featuredmedia'][0].source_url + '" alt="' + element.title.rendered + '">';
    //         novidades_innovation += '</div>';
    //         novidades_innovation += '<h4>';
    //         novidades_innovation += '<a href="' + element.link + '" target="_blank">';
    //         novidades_innovation += element.title.rendered;
    //         novidades_innovation += '</a>';
    //         novidades_innovation += '<span> (' + element.date + ')</span>';
    //         novidades_innovation += '</h4>';

    //         element._embedded['wp:term'].forEach(tag => {
    //             if (tag.length > 0) {
    //                 tag.forEach(tag_nome => {
    //                     // console.log(tag_nome);
    //                     novidades_innovation += '<span>' + tag_nome.name + '</span>';
    //                 });
    //             }
    //         });
    //         novidades_innovation += '</div>';
    //         novidades_innovation += '</hr>';
    //     });
    //     return novidades_innovation;
    // }
    // const urls = ["https://novainnovation.unl.pt/wp-json/wp/v2/posts?_embed&categories=47&lang=pt-pt", "https://novacultura.unl.pt/wp-json/wp/v2/posts?_embed&categories=3&lang=pt-pt"];

    // const getData = async () => {
    //     console.log(urls);
    //     // setLoading(true);
    //     const [result1, result2] = await Promise.all(
    //         urls.map((url) => fetch(url).then((res) => res.json()))
    //     );
    //     // setLoading(false);
    //     // setDataOne(result1);
    //     // setDataTwo(result2);
    //     let tudo_junto = result1.concat(result2);
    //     tudo_junto.sort(function (a, b) {
    //         return new Date(b.date) - new Date(a.date);
    //     });
    //     console.log(tudo_junto);
    //     console.log(faz_me_divs(tudo_junto));
    //     $('#resultados_ajax').html(faz_me_divs(tudo_junto));
    // };

    // // getData();

    function initFancyboxGalleries() {
      if (!window.Fancybox || typeof window.Fancybox.bind !== "function") {
        return;
      }

      const gallerySelector =
        ".wp-block-gallery, .gallery, .blocks-gallery-grid";
      const imageFilePattern =
        /\.(avif|bmp|gif|heic|heif|jpe?g|png|svg|webp)(\?.*)?$/i;
      const groupedLinks = new WeakSet();

      const isLightboxCandidate = (link) => {
        if (!link || !link.querySelector("img")) {
          return false;
        }

        if (
          link.hasAttribute("download") ||
          link.classList.contains("no-fancybox") ||
          link.hasAttribute("data-fancybox-ignore")
        ) {
          return false;
        }

        const href = link.getAttribute("href") || "";
        return imageFilePattern.test(href.trim());
      };

      document.querySelectorAll(gallerySelector).forEach((gallery, index) => {
        const groupName = `gallery-${index + 1}`;

        gallery.querySelectorAll("img").forEach((image) => {
          const parentLink = image.closest("a");
          if (parentLink && gallery.contains(parentLink)) {
            return;
          }

          const source = image.currentSrc || image.getAttribute("src");
          if (!source) {
            return;
          }

          const lightboxLink = document.createElement("a");
          lightboxLink.setAttribute("href", source);
          image.parentNode.insertBefore(lightboxLink, image);
          lightboxLink.appendChild(image);
        });

        gallery.querySelectorAll("a[href]").forEach((link) => {
          const image = link.querySelector("img");
          const href = (link.getAttribute("href") || "").trim();

          if (image && !imageFilePattern.test(href)) {
            const source = image.currentSrc || image.getAttribute("src");
            if (source) {
              link.setAttribute("href", source);
            }
          }

          if (!isLightboxCandidate(link)) {
            return;
          }

          if (!link.getAttribute("data-fancybox")) {
            link.setAttribute("data-fancybox", groupName);
          }
          groupedLinks.add(link);
        });
      });

      document.querySelectorAll("a[href]").forEach((link) => {
        if (groupedLinks.has(link) || !isLightboxCandidate(link)) {
          return;
        }

        link.classList.add("js-fancybox-image");
      });

      if (typeof window.Fancybox.unbind === "function") {
        window.Fancybox.unbind("[data-fancybox]");
        window.Fancybox.unbind("a.js-fancybox-image");
      }

      window.Fancybox.bind("[data-fancybox]", {
        groupAll: false,
   
      });

      window.Fancybox.bind("a.js-fancybox-image", {
        groupAll: false,
      });
    }

    initFancyboxGalleries();

    // Play lottie animations on hover, stop on mouseleave
    $(".lottie-hover-trigger")
      .on("mouseenter", function () {
        const player = $(this).find("lottie-player")[0];
        if (player && typeof player.play === "function") {
          player.play();
        }
      })
      .on("mouseleave", function () {
        const player = $(this).find("lottie-player")[0];
        if (player && typeof player.stop === "function") {
          player.stop();
        }
      });
  });

  // If .vision-page exists, for each h3 h4 or h5 and the paragraphs after it ( inside the class .content ), wrap them in a div
  if ($(".vision-page").length) {
    $(
      ".vision-page .content h3, .vision-page .content h4, .vision-page .content h5",
    ).each(function () {
      $(this)
        .nextUntil("h3, h4, h5")
        .addBack()
        .wrapAll('<div class="vision-section"></div>');
    });
  }

  // Add Masonry layout to blog page
  document.addEventListener("DOMContentLoaded", function () {
    var elem = document.querySelector(".news__archive .list-posts-col");
    if (elem) {
      var msnry = new Masonry(elem, {
        // options
        itemSelector: ".news__container--single",
        columnWidth: ".news__container--single",
        percentPosition: true,
      });
    }
  });

  // Add Masonry layout to new webinars nimbsbinar 2.0
  document.addEventListener("DOMContentLoaded", function () {
    var elem = document.querySelector(".nimsbinars .news__container");
    if (elem) {
      let msnry = new Masonry(elem, {
        itemSelector: ".news__container--single",
        columnWidth: ".news__container--single",
        percentPosition: true,
        gutter: 20,
        fitWidth: true,
        horizontalOrder: true,
      });

      // Wait and run msnry.layout()
      setTimeout(function () {
        if (msnry && typeof msnry.layout === "function") {
          msnry.layout();
        }
      }, 100);
    }
  });

  const menuItems = Array.from(
    document.querySelectorAll(".n__menu > .n__menu-item"),
  );
  const header = document.querySelector(".n__header");
  const menuToggle = document.querySelector(".n__menu-toggle");
  const navPanel = document.querySelector(".n__nav-panel");
  const navLinks = Array.from(document.querySelectorAll(".n__nav-panel a"));
  const submenuToggles = Array.from(
    document.querySelectorAll(".n__submenu-toggle"),
  );
  const mobileMediaQuery = window.matchMedia("(max-width: 1024px)");
  const desktopCloseDelay = 220;
  const desktopCloseTimers = new WeakMap();

  function clearDesktopCloseTimer(menuItem) {
    const timer = desktopCloseTimers.get(menuItem);
    if (typeof timer === "number") {
      window.clearTimeout(timer);
      desktopCloseTimers.delete(menuItem);
    }
  }

  function closeDesktopSubmenu(menuItem) {
    clearDesktopCloseTimer(menuItem);
    menuItem.classList.remove("is-open");
  }

  function closeAllDesktopSubmenus(exceptMenuItem) {
    menuItems.forEach((item) => {
      if (item === exceptMenuItem) {
        return;
      }
      closeDesktopSubmenu(item);
    });
  }

  function openDesktopSubmenu(menuItem) {
    if (mobileMediaQuery.matches) {
      return;
    }

    closeAllDesktopSubmenus(menuItem);
    clearDesktopCloseTimer(menuItem);
    menuItem.classList.add("is-open");
  }

  function scheduleDesktopSubmenuClose(menuItem) {
    if (mobileMediaQuery.matches) {
      return;
    }

    clearDesktopCloseTimer(menuItem);
    const timer = window.setTimeout(() => {
      menuItem.classList.remove("is-open");
      desktopCloseTimers.delete(menuItem);
    }, desktopCloseDelay);

    desktopCloseTimers.set(menuItem, timer);
  }

  function setMenuOpenState(isOpen) {
    if (!header || !menuToggle) {
      return;
    }
    header.classList.toggle("is-menu-open", isOpen);
    document.body.classList.toggle("n__menu-open", isOpen);
    menuToggle.setAttribute("aria-expanded", String(isOpen));
    menuToggle.setAttribute("aria-label", isOpen ? "Close menu" : "Open menu");
  }
  function closeAllMobileSubmenus() {
    submenuToggles.forEach((toggle) => {
      const parentItem = toggle.closest(".n__menu-item");
      if (!parentItem) {
        return;
      }
      parentItem.classList.remove("is-open");
      toggle.setAttribute("aria-expanded", "false");
    });
  }
  function resetDesktopMenuState() {
    setMenuOpenState(false);
    closeAllMobileSubmenus();
    closeAllDesktopSubmenus();
  }
  menuToggle === null || menuToggle === void 0
    ? void 0
    : menuToggle.addEventListener("click", () => {
        const nextState = !(header === null || header === void 0
          ? void 0
          : header.classList.contains("is-menu-open"));
        setMenuOpenState(Boolean(nextState));
      });
  navLinks.forEach((link) => {
    link.addEventListener("click", () => {
      if (!mobileMediaQuery.matches) {
        return;
      }
      const parentItem = link.closest(".n__menu-item");
      if (!parentItem) {
        return;
      }
      const isOpen = parentItem.classList.toggle("is-open");
      const toggle = parentItem.querySelector(":scope > .n__submenu-toggle");
      if (toggle) {
        toggle.setAttribute("aria-expanded", String(isOpen));
      }
      // resetDesktopMenuState();
    });
  });
  submenuToggles.forEach((toggle) => {
    toggle.addEventListener("click", () => {
      if (!mobileMediaQuery.matches) {
        return;
      }
      const parentItem = toggle.closest(".n__menu-item");
      if (!parentItem) {
        return;
      }
      const isOpen = parentItem.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", String(isOpen));
    });
  });
  menuItems.forEach((menuItem) => {
    const submenu = menuItem.querySelector(":scope > .n__sub-menu");
    const topLevelLink = menuItem.querySelector(":scope > .n__menu-link");

    if (!submenu) {
      return;
    }

    if (topLevelLink) {
      topLevelLink.addEventListener("click", () => {
        if (mobileMediaQuery.matches) {
          return;
        }

        closeDesktopSubmenu(menuItem);
        closeAllDesktopSubmenus();
        topLevelLink.blur();
      });
    }

    menuItem.addEventListener("mouseenter", () => openDesktopSubmenu(menuItem));
    menuItem.addEventListener("mouseleave", () =>
      scheduleDesktopSubmenuClose(menuItem),
    );

    submenu.addEventListener("mouseenter", () => openDesktopSubmenu(menuItem));
    submenu.addEventListener("mouseleave", () =>
      scheduleDesktopSubmenuClose(menuItem),
    );

    menuItem.addEventListener("focusin", () => openDesktopSubmenu(menuItem));
    menuItem.addEventListener("focusout", (event) => {
      const nextTarget = event.relatedTarget;
      if (nextTarget instanceof Node && menuItem.contains(nextTarget)) {
        return;
      }

      scheduleDesktopSubmenuClose(menuItem);
    });
  });
  window.addEventListener("resize", () => {
    if (!mobileMediaQuery.matches) {
      resetDesktopMenuState();
      return;
    }
    closeAllDesktopSubmenus();
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      resetDesktopMenuState();
    }
  });
  document.addEventListener("click", (event) => {
    if (
      !mobileMediaQuery.matches ||
      !(header === null || header === void 0
        ? void 0
        : header.classList.contains("is-menu-open"))
    ) {
      return;
    }
    const target = event.target;
    if (!(target instanceof Node)) {
      return;
    }
    if (
      (navPanel === null || navPanel === void 0
        ? void 0
        : navPanel.contains(target)) ||
      (menuToggle === null || menuToggle === void 0
        ? void 0
        : menuToggle.contains(target))
    ) {
      return;
    }
    resetDesktopMenuState();
  });
})(jQuery);

// document.addEventListener("DOMContentLoaded", function () {
//   console.log("got here");
//   function getElementsWithPseudo() {
//     let allElements = document.querySelectorAll("*"); // Get all elements
//     let elementsWithPseudo = [];

//     allElements.forEach((el) => {
//       let before = window.getComputedStyle(el, "::before").content;
//       let after = window.getComputedStyle(el, "::after").content;

//       // If there's content in ::before or ::after, add the parent element
//       if (
//         (before !== "none" && before !== "") ||
//         (after !== "none" && after !== "")
//       ) {
//         elementsWithPseudo.push(el);
//       }
//     });
//     return elementsWithPseudo;
//   }

// Get all elements that have ::before or ::after
// let animatedElements = getElementsWithPseudo();

// console.log(animatedElements);

// Animate them with different values
// animatedElements.forEach((el) => {
//   gsap.to(el, {
//     "--moveY": gsap.utils.random(-50, 50) + "px",
//     "--moveX": gsap.utils.random(-40, 40) + "px",
//     // "--rotate": gsap.utils.random(-10, 10),
//     duration: gsap.utils.random(2, 4),
//     repeat: -1,
//     yoyo: true,
//     ease: "power1.inOut",
//     delay: gsap.utils.random(0, 1),
//   });
// });
// });
