import { createIcons, icons } from 'lucide';

const renderLucideIcons = () => createIcons({ icons });

renderLucideIcons();

document.addEventListener('livewire:navigated', renderLucideIcons);

const iconObserver = new MutationObserver((mutations) => {
    const hasNewIcons = mutations.some(({ addedNodes }) =>
        [...addedNodes].some((node) =>
            node instanceof Element
            && (node.matches('i[data-lucide]') || node.querySelector('i[data-lucide]')),
        ),
    );

    if (hasNewIcons) {
        renderLucideIcons();
    }
});

iconObserver.observe(document.body, { childList: true, subtree: true });
