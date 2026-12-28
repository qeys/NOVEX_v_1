(() => {
    'use strict';

    const shopId = Number(document.body.dataset.shopId);
    const requestedView = document.body.dataset.view || 'account';
    const state = { shop: null, csrfToken: '', customer: null, orders: [], addresses: [] };
    const app = document.getElementById('customerApp');
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[character]);
    const money = value => '$' + Number(value || 0).toFixed(2);
    const storeUrl = () => `store.php?shop=${shopId}`;
    const accountUrl = (view, params = {}) => {
        const url = new URL('customer.php', window.location.href);
        url.searchParams.set('shop', String(shopId));
        url.searchParams.set('view', view);
        Object.entries(params).forEach(([key, value]) => url.searchParams.set(key, String(value)));
        return url.toString();
    };
    const statusLabel = status => ({
        pending: 'Pending confirmation',
        confirmed: 'Confirmed',
        preparing: 'Preparing',
        ready: 'Ready',
        out_for_delivery: 'Out for delivery',
        completed: 'Completed',
        cancelled: 'Cancelled',
    }[status] || status);
    const post = async (action, data = {}) => {
        const url = new URL('store_api.php', window.location.href);
        url.searchParams.set('action', action);
        url.searchParams.set('shop', String(shopId));
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({ ...data, csrf_token: state.csrfToken }),
        });
        const result = await response.json();
        if (!response.ok || result.success !== true) throw new Error(result.error || 'Unable to complete this request.');
        return result.data;
    };
    const get = async (action, params = {}) => {
        const url = new URL('store_api.php', window.location.href);
        url.searchParams.set('action', action);
        url.searchParams.set('shop', String(shopId));
        Object.entries(params).forEach(([key, value]) => url.searchParams.set(key, String(value)));
        const response = await fetch(url, { credentials: 'same-origin' });
        const result = await response.json();
        if (!response.ok || result.success !== true) throw new Error(result.error || 'Unable to load this page.');
        return result.data;
    };
    const showMessage = (host, text, isError = false) => {
        if (!host) return;
        host.textContent = text;
        host.classList.toggle('success', !isError && Boolean(text));
        host.setAttribute('role', isError ? 'alert' : 'status');
    };
    const authLayout = (title, description, form, links = '') => `
        <section class="account-auth-layout">
            <aside class="account-story">
                <div><i class="bi bi-stars" aria-hidden="true"></i><h1>Shop with confidence.</h1><p>Keep your orders, delivery details and account information together in one secure place.</p></div>
                <div class="account-story-note">Your customer account is private to ${escapeHtml(state.shop?.name || 'this shop')}.</div>
            </aside>
            <div class="account-form-panel">
                <h2>${escapeHtml(title)}</h2><p class="account-subtitle">${escapeHtml(description)}</p>
                ${form}
                <div class="account-form-links">${links}</div>
            </div>
        </section>`;
    const linkTo = (view, label, params = {}) => `<a href="${escapeHtml(accountUrl(view, params))}">${escapeHtml(label)}</a>`;
    const renderLogin = () => {
        app.innerHTML = authLayout('Welcome back', 'Sign in with the phone number or email on your customer account.', `
            <form class="account-form" id="customerLoginForm">
                <label>Phone or email<input class="account-input" name="identifier" autocomplete="username" maxlength="190" required></label>
                <label>Password<input class="account-input" name="password" type="password" autocomplete="current-password" required></label>
                <label class="d-flex align-items-center gap-2"><input type="checkbox" name="remember_me" value="1">Remember me on this device</label>
                <div class="account-alert" data-form-message></div>
                <button class="account-primary" type="submit">Sign in</button>
            </form>
        `, `${linkTo('forgot', 'Forgot password?')}${linkTo('register', 'Create an account')}`);
    };
    const renderRegister = () => {
        app.innerHTML = authLayout('Create your account', 'Use your phone number to sign in. Email is optional and can be added later.', `
            <form class="account-form" id="customerRegisterForm">
                <label>Full name<input class="account-input" name="name" autocomplete="name" maxlength="150" required></label>
                <label>Phone number<input class="account-input" name="phone" type="tel" autocomplete="tel" maxlength="40" required></label>
                <label>Email address <span class="fw-normal">(optional)</span><input class="account-input" name="email" type="email" autocomplete="email" maxlength="190"></label>
                <label>Password<input class="account-input" name="password" type="password" minlength="10" maxlength="200" autocomplete="new-password" required></label>
                <label>Confirm password<input class="account-input" name="password_confirmation" type="password" minlength="10" maxlength="200" autocomplete="new-password" required></label>
                <label class="d-flex align-items-center gap-2"><input type="checkbox" name="remember_me" value="1">Remember me on this device</label>
                <div class="account-alert" data-form-message></div>
                <button class="account-primary" type="submit">Create account</button>
            </form>
        `, `${linkTo('login', 'Already have an account? Sign in')}${`<a href="${escapeHtml(storeUrl())}">Continue as guest</a>`}`);
    };
    const renderForgot = () => {
        app.innerHTML = authLayout('Recover your account', 'Enter the phone number or email associated with your account. We will send recovery instructions if a matching account exists.', `
            <form class="account-form" id="customerForgotForm">
                <label>Phone or email<input class="account-input" name="identifier" autocomplete="username" maxlength="190" required></label>
                <div class="account-alert" data-form-message></div>
                <button class="account-primary" type="submit">Send recovery instructions</button>
            </form>
        `, `${linkTo('login', 'Back to sign in')}`);
    };
    const renderReset = () => {
        const token = new URLSearchParams(window.location.search).get('token') || '';
        app.innerHTML = authLayout('Choose a new password', 'Use a new password with at least 10 characters.', `
            <form class="account-form" id="customerResetForm">
                <label>Recovery link or 6-digit SMS code<input class="account-input" name="token" value="${escapeHtml(token)}" maxlength="64" autocomplete="one-time-code" required></label>
                <label>New password<input class="account-input" name="password" type="password" minlength="10" maxlength="200" autocomplete="new-password" required></label>
                <label>Confirm new password<input class="account-input" name="password_confirmation" type="password" minlength="10" maxlength="200" autocomplete="new-password" required></label>
                <div class="account-alert" data-form-message></div>
                <button class="account-primary" type="submit">Update password</button>
            </form>
        `, `${linkTo('login', 'Back to sign in')}`);
    };
    const sidebar = active => `
        <aside class="account-sidebar">
            <div class="account-sidebar-profile"><span class="account-avatar">${escapeHtml((state.customer?.name || 'C').slice(0, 1).toUpperCase())}</span><strong>${escapeHtml(state.customer?.name || '')}</strong><small>${escapeHtml(state.customer?.email || state.customer?.phone || '')}</small></div>
            <nav aria-label="Customer account">
                <a class="${active === 'account' ? 'active' : ''}" href="${escapeHtml(accountUrl('account'))}"><i class="bi bi-grid me-2" aria-hidden="true"></i>Overview</a>
                <a class="${active === 'orders' ? 'active' : ''}" href="${escapeHtml(accountUrl('orders'))}"><i class="bi bi-box-seam me-2" aria-hidden="true"></i>My orders</a>
                <a class="${active === 'profile' ? 'active' : ''}" href="${escapeHtml(accountUrl('profile'))}"><i class="bi bi-person me-2" aria-hidden="true"></i>My profile</a>
                <a class="${active === 'addresses' ? 'active' : ''}" href="${escapeHtml(accountUrl('addresses'))}"><i class="bi bi-geo-alt me-2" aria-hidden="true"></i>Saved addresses</a>
            </nav>
        </aside>`;
    const orderCard = order => `
        <article class="account-order">
            <div class="account-order-heading">
                <a class="account-order-code" href="${escapeHtml(accountUrl('order', { order_id: order.id }))}">${escapeHtml(order.order_code)}</a>
                <span class="account-status ${escapeHtml(order.status)}">${escapeHtml(statusLabel(order.status))}</span>
            </div>
            <div class="account-order-meta">${escapeHtml(new Date(order.created_at.replace(' ', 'T')).toLocaleString())} · ${escapeHtml(order.fulfillment_method === 'pickup' ? 'Store pickup' : 'Delivery')}</div>
            <div class="d-flex justify-content-between align-items-center gap-2 mt-2"><strong>${money(order.total)}</strong><a class="small" href="${escapeHtml(accountUrl('order', { order_id: order.id }))}">View details</a></div>
        </article>`;
    const renderOrderList = (orders, isDashboard = false) => {
        const displayed = isDashboard ? orders.slice(0, 5) : orders;
        return displayed.length ? displayed.map(orderCard).join('') : '<div class="account-empty">Your online order history will appear here.</div>';
    };
    const customerLayout = (active, title, description, content) => `
        <div class="account-shell">${sidebar(active)}
            <section class="account-content">
                <header class="account-content-header"><div><h1 class="account-page-title">${escapeHtml(title)}</h1><p>${escapeHtml(description)}</p></div><a class="account-secondary text-decoration-none" href="${escapeHtml(storeUrl())}">Continue shopping</a></header>
                ${content}
            </section>
        </div>`;
    const renderDashboard = async () => {
        const result = await get('customer_orders');
        state.orders = result.orders || [];
        const pending = state.orders.filter(order => ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery'].includes(order.status)).length;
        const completed = state.orders.filter(order => order.status === 'completed').length;
        const cancelled = state.orders.filter(order => order.status === 'cancelled').length;
        app.innerHTML = customerLayout('account', `Hello, ${state.customer.name.split(/\s+/)[0]}`, 'Welcome to your personal shopping account.', `
            <div class="account-stats">
                <div class="account-stat"><span>All orders</span><strong>${state.orders.length}</strong></div>
                <div class="account-stat"><span>Pending</span><strong>${pending}</strong></div>
                <div class="account-stat"><span>Completed</span><strong>${completed}</strong></div>
                <div class="account-stat"><span>Cancelled</span><strong>${cancelled}</strong></div>
            </div>
            ${!state.customer.phone_verified ? `<div class="account-card"><strong>Verify your phone number</strong><p class="account-muted mt-2">Phone verification is required to claim eligible guest orders and confirm a phone-number change.</p><button class="account-secondary" id="requestPhoneVerification" type="button">Send verification code</button><form class="account-form mt-3" id="verifyPhoneForm" hidden><label>6-digit code<input class="account-input" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required></label><div class="account-alert" data-form-message></div><button class="account-primary" type="submit">Verify phone</button></form></div>` : ''}
            <div class="account-card"><div class="d-flex justify-content-between gap-2 align-items-center"><h3>Recent orders</h3><a href="${escapeHtml(accountUrl('orders'))}">View all</a></div>${renderOrderList(state.orders, true)}</div>
            <div class="account-card"><h3>Link a previous guest order</h3><p class="account-muted">Enter the order code. A verification code is sent to the phone number originally used for that order. Orders are never linked by name or phone match alone.</p><form class="account-form" id="claimOrderForm"><label>Guest order code<input class="account-input" name="order_code" placeholder="WEB-..." maxlength="32" required></label><div class="account-alert" data-form-message></div><button class="account-secondary" type="submit">Verify order ownership</button></form><form class="account-form mt-3" id="claimOrderVerifyForm" hidden><label>6-digit code<input class="account-input" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required></label><div class="account-alert" data-form-message></div><button class="account-primary" type="submit">Add order to my history</button></form></div>
        `);
    };
    const renderOrders = async () => {
        const result = await get('customer_orders');
        state.orders = result.orders || [];
        app.innerHTML = customerLayout('orders', 'My orders', 'Review pending, completed and cancelled orders, or open an order to check its current status.', `
            <div class="account-card">
                <div class="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Filter order history">
                    <button class="account-secondary" type="button" data-order-filter="all">All (${state.orders.length})</button>
                    <button class="account-secondary" type="button" data-order-filter="pending">Pending (${state.orders.filter(order => ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery'].includes(order.status)).length})</button>
                    <button class="account-secondary" type="button" data-order-filter="completed">Completed (${state.orders.filter(order => order.status === 'completed').length})</button>
                    <button class="account-secondary" type="button" data-order-filter="cancelled">Cancelled (${state.orders.filter(order => order.status === 'cancelled').length})</button>
                </div>
                <div id="customerOrderList">${renderOrderList(state.orders)}</div>
            </div>`);
    };
    const renderOrder = async () => {
        const orderId = new URLSearchParams(window.location.search).get('order_id');
        const result = await get('customer_order_details', { order_id: orderId || '' });
        const order = result.order;
        const steps = ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'completed'];
        const currentStep = steps.indexOf(order.status);
        const items = (order.items || []).map(item => `
            <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                <div><strong>${Number(item.quantity)} × ${escapeHtml(item.product_name)}</strong>${item.variant_options ? `<div class="account-muted">${escapeHtml(item.variant_options)}</div>` : ''}<div class="account-muted">${money(item.unit_price)} each</div></div>
                <strong>${money(item.line_total)}</strong>
            </div>`).join('');
        app.innerHTML = customerLayout('orders', 'Order details', `Order ${order.order_code} · placed ${new Date(order.created_at.replace(' ', 'T')).toLocaleString()}`, `
            <div class="account-card">
                <div class="account-order-heading"><strong>${escapeHtml(order.order_code)}</strong><span class="account-status ${escapeHtml(order.status)}">${escapeHtml(statusLabel(order.status))}</span></div>
                <div class="account-order-progress">${steps.map((step, index) => `<span class="${order.status !== 'cancelled' && currentStep >= index ? 'done' : ''}">${escapeHtml(statusLabel(step))}</span>`).join('')}</div>
                ${order.status === 'cancelled' ? '<p class="account-muted">This order was cancelled. Contact the shop if you need help.</p>' : ''}
                <div class="account-muted">${escapeHtml(order.fulfillment_method === 'pickup' ? 'Store pickup' : 'Delivery')}${order.delivery_address ? ` · ${escapeHtml(order.delivery_address)}` : ''}</div>
                <div class="mt-3">${items || '<p class="account-muted">No item details are available.</p>'}</div>
                <div class="mt-3 ms-auto" style="max-width:320px">
                    <div class="d-flex justify-content-between py-1"><span>Subtotal</span><span>${money(order.subtotal)}</span></div>
                    ${Number(order.discount_amount) ? `<div class="d-flex justify-content-between py-1"><span>Discount ${order.coupon_code ? `(${escapeHtml(order.coupon_code)})` : ''}</span><span>−${money(order.discount_amount)}</span></div>` : ''}
                    <div class="d-flex justify-content-between py-1"><span>Tax</span><span>${money(order.tax_total)}</span></div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-1 fw-bold"><span>Total</span><span>${money(order.total)}</span></div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3"><button class="account-primary" type="button" id="reorderButton" data-order-id="${Number(order.id)}">Reorder available items</button><a class="account-secondary text-decoration-none" href="${escapeHtml(accountUrl('orders'))}">Back to order history</a></div>
            </div>`);
    };
    const renderProfile = async () => {
        const result = await get('customer_profile');
        state.customer = result.customer;
        app.innerHTML = customerLayout('profile', 'My profile', 'Update your account contact details and security settings.', `
            <div class="account-card"><h3>Personal details</h3>
                <form class="account-form" id="customerProfileForm">
                    <label>Full name<input class="account-input" name="name" maxlength="150" value="${escapeHtml(state.customer.name)}" required></label>
                    <label>Email address <span class="fw-normal">(optional)</span><input class="account-input" name="email" type="email" maxlength="190" value="${escapeHtml(state.customer.email)}"></label>
                    <div class="account-alert" data-form-message></div><button class="account-primary" type="submit">Save profile</button>
                </form>
                <div class="mt-4"><strong>Phone number</strong><p class="account-muted mb-2">${escapeHtml(state.customer.phone)} · ${state.customer.phone_verified ? 'Verified' : 'Not verified'}</p>
                    <form class="account-form" id="changePhoneForm"><label>New phone number<input class="account-input" name="phone" type="tel" maxlength="40" required></label><div class="account-alert" data-form-message></div><button class="account-secondary" type="submit">Verify new number</button></form>
                    <form class="account-form mt-3" id="changePhoneVerifyForm" hidden><label>6-digit verification code<input class="account-input" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required></label><div class="account-alert" data-form-message></div><button class="account-primary" type="submit">Update phone number</button></form>
                    ${!state.customer.phone_verified ? `<button class="account-secondary mt-3" id="requestPhoneVerification" type="button">Verify current number</button><form class="account-form mt-3" id="verifyPhoneForm" hidden><label>6-digit verification code<input class="account-input" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required></label><div class="account-alert" data-form-message></div><button class="account-primary" type="submit">Verify phone</button></form>` : ''}
                </div>
            </div>
            <div class="account-card"><h3>Change password</h3><form class="account-form" id="customerPasswordForm">
                <label>Current password<input class="account-input" name="current_password" type="password" autocomplete="current-password" required></label>
                <label>New password<input class="account-input" name="password" type="password" minlength="10" maxlength="200" autocomplete="new-password" required></label>
                <label>Confirm new password<input class="account-input" name="password_confirmation" type="password" minlength="10" maxlength="200" autocomplete="new-password" required></label>
                <div class="account-alert" data-form-message></div><button class="account-primary" type="submit">Change password</button>
            </form></div>`);
    };
    const renderAddresses = async () => {
        const result = await get('customer_addresses');
        state.addresses = result.addresses || [];
        const list = state.addresses.length ? state.addresses.map(address => `
            <article class="account-address">
                <div><strong>${escapeHtml(address.label)}${Number(address.is_default) ? ' · Default' : ''}</strong><div class="account-muted">${escapeHtml(address.recipient_name)} · ${escapeHtml(address.phone)}</div><div class="account-muted">${escapeHtml(address.address)}</div></div>
                <div class="d-flex gap-2"><button class="account-secondary" type="button" data-edit-address="${Number(address.id)}">Edit</button><button class="account-danger" type="button" data-delete-address="${Number(address.id)}">Delete</button></div>
            </article>`).join('') : '<div class="account-empty">You have not saved any addresses yet.</div>';
        app.innerHTML = customerLayout('addresses', 'Saved addresses', 'Manage the delivery addresses for this shop.', `
            <div class="account-card"><h3>Your addresses</h3><div id="addressList">${list}</div></div>
            <div class="account-card"><h3 id="addressFormTitle">Add an address</h3><form class="account-form" id="customerAddressForm">
                <input type="hidden" name="id">
                <div class="account-grid-2"><label>Label<input class="account-input" name="label" maxlength="60" value="Home" required></label><label>Recipient name<input class="account-input" name="recipient_name" maxlength="150" required></label></div>
                <label>Phone<input class="account-input" name="phone" type="tel" maxlength="40" required></label>
                <label>Delivery address<textarea class="account-input" name="address" maxlength="1000" required></textarea></label>
                <label class="d-flex align-items-center gap-2"><input type="checkbox" name="is_default" value="1">Set as default</label>
                <div class="account-alert" data-form-message></div><div class="d-flex gap-2"><button class="account-primary" type="submit">Save address</button><button class="account-secondary" type="reset">Clear form</button></div>
            </form></div>`);
    };
    const render = async view => {
        const protectedViews = ['account', 'orders', 'order', 'profile', 'addresses'];
        if (protectedViews.includes(view) && !state.customer) {
            window.location.replace(accountUrl('login'));
            return;
        }
        document.getElementById('customerLogoutButton').hidden = !state.customer;
        if (view === 'login') return renderLogin();
        if (view === 'register') return renderRegister();
        if (view === 'forgot') return renderForgot();
        if (view === 'reset') return renderReset();
        if (view === 'orders') return renderOrders();
        if (view === 'order') return renderOrder();
        if (view === 'profile') return renderProfile();
        if (view === 'addresses') return renderAddresses();
        return renderDashboard();
    };
    const formData = form => Object.fromEntries(new FormData(form).entries());

    app.addEventListener('submit', async event => {
        const form = event.target.closest('form');
        if (!form) return;
        event.preventDefault();
        const values = formData(form);
        const message = form.querySelector('[data-form-message]');
        const submit = form.querySelector('[type="submit"]');
        if (submit) submit.disabled = true;
        showMessage(message, '');
        try {
            if (form.id === 'customerLoginForm') {
                const result = await post('customer_login', { ...values, remember_me: Boolean(values.remember_me) });
                state.customer = result.customer;
                window.location.assign(accountUrl('account'));
                return;
            }
            if (form.id === 'customerRegisterForm') {
                if (values.password !== values.password_confirmation) throw new Error('The password fields do not match.');
                const result = await post('customer_register', { ...values, remember_me: Boolean(values.remember_me) });
                state.customer = result.customer;
                window.location.assign(accountUrl('account'));
                return;
            }
            if (form.id === 'customerForgotForm') {
                const result = await post('customer_forgot_password', values);
                showMessage(message, result.message);
                return;
            }
            if (form.id === 'customerResetForm') {
                if (values.password !== values.password_confirmation) throw new Error('The password fields do not match.');
                const result = await post('customer_reset_password', values);
                showMessage(message, result.message);
                form.reset();
                setTimeout(() => window.location.assign(accountUrl('login')), 1200);
                return;
            }
            if (form.id === 'customerProfileForm') {
                const result = await post('customer_profile_save', values);
                state.customer = result.customer;
                showMessage(message, 'Your profile has been saved.');
                return;
            }
            if (form.id === 'customerPasswordForm') {
                if (values.password !== values.password_confirmation) throw new Error('The password fields do not match.');
                const result = await post('customer_password_change', values);
                form.reset();
                showMessage(message, result.message);
                return;
            }
            if (form.id === 'customerAddressForm') {
                await post('customer_address_save', { ...values, is_default: Boolean(values.is_default) });
                await renderAddresses();
                return;
            }
            if (form.id === 'changePhoneForm') {
                const result = await post('customer_phone_change_request', values);
                form.dataset.phone = values.phone;
                form.hidden = true;
                const verification = document.getElementById('changePhoneVerifyForm');
                verification.hidden = false;
                showMessage(verification.querySelector('[data-form-message]'), result.message);
                return;
            }
            if (form.id === 'changePhoneVerifyForm') {
                await post('customer_phone_change', values);
                await renderProfile();
                return;
            }
            if (form.id === 'verifyPhoneForm') {
                const result = await post('customer_phone_verify', values);
                showMessage(message, result.message);
                setTimeout(() => renderProfile(), 900);
                return;
            }
            if (form.id === 'claimOrderForm') {
                const result = await post('customer_guest_order_claim_request', values);
                document.getElementById('claimOrderVerifyForm').hidden = false;
                showMessage(message, result.message);
                return;
            }
            if (form.id === 'claimOrderVerifyForm') {
                const result = await post('customer_guest_order_claim_verify', values);
                showMessage(message, result.message);
                setTimeout(() => renderDashboard(), 900);
            }
        } catch (error) {
            showMessage(message, error.message, true);
        } finally {
            if (submit && submit.isConnected) submit.disabled = false;
        }
    });

    app.addEventListener('click', async event => {
        const filter = event.target.closest('[data-order-filter]');
        if (filter) {
            const kind = filter.dataset.orderFilter;
            document.querySelectorAll('#customerOrderList .account-order').forEach((card, index) => {
                const order = state.orders[index];
                const visible = kind === 'all'
                    || (kind === 'pending' && ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery'].includes(order?.status))
                    || order?.status === kind;
                card.hidden = !visible;
            });
            return;
        }

        const editAddress = event.target.closest('[data-edit-address]');
        if (editAddress) {
            const address = state.addresses.find(item => Number(item.id) === Number(editAddress.dataset.editAddress));
            if (!address) return;
            const form = document.getElementById('customerAddressForm');
            form.elements.id.value = address.id;
            form.elements.label.value = address.label;
            form.elements.recipient_name.value = address.recipient_name;
            form.elements.phone.value = address.phone;
            form.elements.address.value = address.address;
            form.elements.is_default.checked = Number(address.is_default) === 1;
            document.getElementById('addressFormTitle').textContent = 'Edit address';
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        const deleteAddress = event.target.closest('[data-delete-address]');
        if (deleteAddress) {
            if (!window.confirm('Delete this saved address?')) return;
            try {
                await post('customer_address_delete', { id: Number(deleteAddress.dataset.deleteAddress) });
                await renderAddresses();
            } catch (error) {
                window.alert(error.message);
            }
            return;
        }

        if (event.target.closest('#requestPhoneVerification')) {
            try {
                const result = await post('customer_phone_verify_request');
                const form = document.getElementById('verifyPhoneForm');
                form.hidden = false;
                showMessage(form.querySelector('[data-form-message]'), result.message);
            } catch (error) {
                window.alert(error.message);
            }
        }

        if (event.target.closest('#reorderButton')) {
            const button = event.target.closest('#reorderButton');
            button.disabled = true;
            try {
                const result = await post('customer_reorder', { order_id: Number(button.dataset.orderId) });
                if (!result.items.length) throw new Error('No products from this order are currently available.');
                const key = `xisaabiye-store-cart-${shopId}`;
                const cart = JSON.parse(localStorage.getItem(key) || '{}');
                result.items.forEach(item => {
                    const cartKey = JSON.stringify([Number(item.product_id), item.size || '', item.color || '']);
                    cart[cartKey] = Math.min(999, Number(cart[cartKey] || 0) + Number(item.quantity));
                });
                localStorage.setItem(key, JSON.stringify(cart));
                window.location.assign(storeUrl());
            } catch (error) {
                window.alert(error.message);
                button.disabled = false;
            }
        }
    });

    document.getElementById('customerLogoutButton').addEventListener('click', async event => {
        event.currentTarget.disabled = true;
        try {
            await post('customer_logout');
            state.customer = null;
            window.location.assign(accountUrl('login'));
        } catch (error) {
            window.alert(error.message);
            event.currentTarget.disabled = false;
        }
    });

    const boot = async () => {
        if (!shopId) throw new Error('This customer account link does not include a valid shop.');
        const result = await get('account_bootstrap');
        state.shop = result.shop;
        state.csrfToken = result.csrf_token;
        state.customer = result.customer;
        document.getElementById('accountStoreName').textContent = state.shop.name;
        document.title = `Customer account · ${state.shop.name}`;
        if (state.customer && ['login', 'register', 'forgot'].includes(requestedView)) {
            window.location.replace(accountUrl('account'));
            return;
        }
        await render(requestedView);
    };

    boot().catch(error => {
        app.innerHTML = `<section class="account-auth-layout"><div class="account-form-panel"><h1 class="account-page-title">Account unavailable</h1><p class="account-muted">${escapeHtml(error.message)}</p><a class="account-primary d-inline-block text-decoration-none" href="${escapeHtml(storeUrl())}">Return to the store</a></div></section>`;
    });
})();
