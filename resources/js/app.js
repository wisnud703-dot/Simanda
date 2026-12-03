import './bootstrap';
import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import collapse from '@alpinejs/collapse';
import { createIcons } from 'lucide';
import * as icons from './icons';
import AOS from 'aos';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

Alpine.plugin(intersect);
Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();

gsap.registerPlugin(ScrollTrigger);
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const initSimandaMotion = () => {
    // 1. Render Lucide vector icons
    createIcons({ icons });

    // 2. Scroll Progress Bar
    const progressBar = document.getElementById('scroll-progress');
    if (progressBar) {
        const updateProgress = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
            progressBar.style.width = `${pct}%`;
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }

    // 3. AOS Declarative Scroll Animations
    AOS.init({
        duration: 320,
        easing: 'ease-out-cubic',
        once: true,
        offset: 56,
        disable: () => prefersReducedMotion,
    });

    if (prefersReducedMotion) return;

    // 4. Lenis Silky Smooth Scroll (synced with GSAP ScrollTrigger)
    if (document.body.dataset.smoothScroll === 'true') {
        const lenis = new Lenis({
            duration: 1.05,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
        });

        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);

        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (e) => {
                const targetId = anchor.getAttribute('href');
                if (targetId && targetId.length > 1) {
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        lenis.scrollTo(targetEl, { offset: -72 });
                    }
                }
            });
        });
    }

    // 5. Hero Entrance Choreography
    const heroItems = document.querySelectorAll('[data-gsap="hero-item"]');
    if (heroItems.length > 0) {
        gsap.from(heroItems, {
            y: 28,
            opacity: 0,
            duration: 0.32,
            stagger: 0.11,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        });
    }

    const heroVisual = document.querySelector('[data-gsap="hero-visual"]');
    if (heroVisual) {
        gsap.from(heroVisual, {
            y: 34,
            scale: 0.96,
            opacity: 0,
            duration: 0.32,
            delay: 0.18,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        });
    }

    // 6. Staggered Reveal for Dashboard / Section Cards
    document.querySelectorAll('[data-gsap="stagger-group"]').forEach((group) => {
        const children = group.querySelectorAll('[data-gsap="stagger-item"]');
        if (!children.length) return;
        gsap.from(children, {
            y: 22,
            opacity: 0,
            duration: 0.28,
            stagger: 0.08,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: group,
                start: 'top 86%',
                once: true,
            },
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSimandaMotion);
} else {
    initSimandaMotion();
}
