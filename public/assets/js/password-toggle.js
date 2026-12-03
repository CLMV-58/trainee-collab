document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[type="password"]').forEach(function (input) {
        const wrapper = document.createElement('div');
        const toggle = document.createElement('button');
        const fieldLabel = input.labels?.[0]?.textContent.trim() || 'password';
        const showIcon = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        const hideIcon = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18"></path><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a14.8 14.8 0 0 1-3.1 4.1"></path><path d="M6.6 6.6C4.1 8.2 2.5 12 2.5 12s3.5 7 9.5 7a10.5 10.5 0 0 0 2.4-.3"></path></svg>';

        wrapper.className = 'position-relative';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);
        input.classList.add('pe-5');

        toggle.type = 'button';
        toggle.className = 'btn btn-link position-absolute top-50 end-0 translate-middle-y z-1 p-2 me-1 text-secondary';
        toggle.innerHTML = showIcon;
        toggle.setAttribute('aria-label', `Show ${fieldLabel}`);
        toggle.title = `Show ${fieldLabel}`;

        if (input.id) {
            toggle.setAttribute('aria-controls', input.id);
        }

        toggle.addEventListener('click', function () {
            const isVisible = input.type === 'text';

            input.type = isVisible ? 'password' : 'text';
            toggle.innerHTML = isVisible ? showIcon : hideIcon;
            toggle.setAttribute('aria-label', `${isVisible ? 'Show' : 'Hide'} ${fieldLabel}`);
            toggle.title = `${isVisible ? 'Show' : 'Hide'} ${fieldLabel}`;
        });

        wrapper.appendChild(toggle);
    });
});
