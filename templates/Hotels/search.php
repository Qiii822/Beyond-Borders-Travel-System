<?php
/**
 * @var \App\View\AppView $this
 * @var array $countries
 */
?>
<section id="hero-hotels" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); position: relative; min-height: 400px; display: flex; align-items: center; color: white;">
    <picture style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; opacity: 0.3;">
        <img src="https://cdn.wallpapersafari.com/82/94/XOIWzN.jpg" alt="Hotel hero" style="width: 100%; height: 100%; object-fit: cover;">
    </picture>

    <div style="position: relative; z-index: 1; width: 100%; padding: 2rem 1rem;">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
                <!-- Left: Hero text -->
                <div>
                    <h1 style="font-size: 2.5rem; font-weight: 700; margin: 0 0 0.75rem;">Find Your Perfect Hotel</h1>
                    <p style="font-size: 1.1rem; margin: 0; opacity: 0.95;">Search quality accommodations worldwide. Best rates guaranteed.</p>
                </div>

                <!-- Right: Search card -->
                <div style="background: white; color: #333; border-radius: 8px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <?= $this->Form->create(null, [
                        'type' => 'get',
                        'url' => ['action' => 'results'],
                        'class' => 'hotel-search-form'
                    ]) ?>

                    <!-- Hidden state inputs -->
                    <input type="hidden" name="guests" id="guests_hidden" value="1">

                    <!-- Row 1: Guests dropdown (like passengers) -->
                    <div style="margin-bottom: 1rem;">
                        <div class="fs-dropdown" id="dd-guests" style="width: 100%;">
                            <button type="button" class="fs-dropdown-btn" id="dd-guests-btn" style="width: 100%; text-align: left; padding: 10px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: space-between;" aria-haspopup="true" aria-expanded="false">
                                <span id="dd-guests-label">1 guest</span>
                                <svg class="fs-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>
                            </button>
                            <div class="fs-dropdown-panel" id="dd-guests-panel" style="display: none; position: absolute; background: white; border: 1px solid #e5e7eb; border-radius: 4px; padding: 1rem; margin-top: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.1); z-index: 10; min-width: 200px;">
                                <div style="margin-bottom: 1rem;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                        <label style="font-weight: 500;">Adults</label>
                                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                                            <button type="button" class="fs-step-btn" data-target="guests" data-action="dec" style="width: 24px; height: 24px; border: 1px solid #e5e7eb; background: white; cursor: pointer; border-radius: 2px;">−</button>
                                            <span id="val-guests" style="min-width: 20px; text-align: center;">1</span>
                                            <button type="button" class="fs-step-btn fs-step-btn--add" data-target="guests" data-action="inc" style="width: 24px; height: 24px; border: 1px solid #e5e7eb; background: white; cursor: pointer; border-radius: 2px;">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align: center;">
                                    <button type="button" id="dd-guests-done" style="padding: 8px 16px; background: #0B1F3B; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">Done</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Country + City -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem;">
                        <div>
                            <label style="font-size: 0.875rem; font-weight: 500; color: #6b7280; display: block; margin-bottom: 0.25rem;">Country</label>
                            <?= $this->Form->control('country_id', [
                                'type' => 'select',
                                'options' => $countries,
                                'empty' => '-- Any --',
                                'id' => 'country_id',
                                'class' => 'form-control',
                                'label' => false,
                                'style' => 'padding: 8px 10px; font-size: 0.95rem;'
                            ]) ?>
                        </div>
                        <div>
                            <label style="font-size: 0.875rem; font-weight: 500; color: #6b7280; display: block; margin-bottom: 0.25rem;">City</label>
                            <?= $this->Form->control('city', [
                                'type' => 'text',
                                'id' => 'city',
                                'class' => 'form-control',
                                'placeholder' => 'Sydney, Melbourne...',
                                'label' => false,
                                'style' => 'padding: 8px 10px; font-size: 0.95rem;'
                            ]) ?>
                        </div>
                    </div>

                    <!-- Row 3: Check-in / Check-out -->
                    <?php
                    $today = date('Y-m-d');
                    $maxDate = date('Y-m-d', strtotime('+4 years'));
                    ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem;">
                        <div>
                            <label style="font-size: 0.875rem; font-weight: 500; color: #6b7280; display: block; margin-bottom: 0.25rem;">Check-in</label>
                            <?= $this->Form->control('check_in', [
                                'type' => 'date',
                                'id' => 'check_in',
                                'class' => 'form-control',
                                'label' => false,
                                'min' => $today,
                                'max' => $maxDate,
                                'style' => 'padding: 8px 10px; font-size: 0.95rem;'
                            ]) ?>
                        </div>
                        <div>
                            <label style="font-size: 0.875rem; font-weight: 500; color: #6b7280; display: block; margin-bottom: 0.25rem;">Check-out</label>
                            <?= $this->Form->control('check_out', [
                                'type' => 'date',
                                'id' => 'check_out',
                                'class' => 'form-control',
                                'label' => false,
                                'min' => $today,
                                'max' => $maxDate,
                                'style' => 'padding: 8px 10px; font-size: 0.95rem;'
                            ]) ?>
                        </div>
                    </div>

                    <!-- Row 4: Star rating + Price -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <div>
                            <label style="font-size: 0.875rem; font-weight: 500; color: #6b7280; display: block; margin-bottom: 0.25rem;">Min Rating</label>
                            <?= $this->Form->control('min_star', [
                                'type' => 'select',
                                'options' => [
                                    1 => '★ 1+', 2 => '★★ 2+', 3 => '★★★ 3+', 4 => '★★★★ 4+', 5 => '★★★★★ 5'
                                ],
                                'empty' => '-- Any --',
                                'id' => 'min_star',
                                'class' => 'form-control',
                                'label' => false,
                                'style' => 'padding: 8px 10px; font-size: 0.95rem;'
                            ]) ?>
                        </div>
                        <div>
                            <label style="font-size: 0.875rem; font-weight: 500; color: #6b7280; display: block; margin-bottom: 0.25rem;">Max Price</label>
                            <?= $this->Form->control('max_price', [
                                'type' => 'number',
                                'min' => 0,
                                'step' => '10',
                                'id' => 'max_price',
                                'class' => 'form-control',
                                'placeholder' => 'AUD/night',
                                'label' => false,
                                'style' => 'padding: 8px 10px; font-size: 0.95rem;'
                            ]) ?>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" style="width: 100%; padding: 10px; background: #0B1F3B; color: white; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 0.95rem;">Search Hotels</button>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section style="padding: 4rem 1rem; background: #f3f4f6;">
    <div style="max-width: 900px; margin: 0 auto;">
        <h2 style="text-align: center; color: #0B1F3B; margin-bottom: 3rem; font-size: 1.9rem; font-weight: 700;">Why Book With Us</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">✓</div>
                <h3 style="margin: 0.5rem 0; font-weight: 600;">Best Prices</h3>
                <p style="margin: 0; color: #6b7280;">Lowest rates on quality hotels</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">★</div>
                <h3 style="margin: 0.5rem 0; font-weight: 600;">Curated Selection</h3>
                <p style="margin: 0; color: #6b7280;">Hand-picked quality accommodations</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">24/7</div>
                <h3 style="margin: 0.5rem 0; font-weight: 600;">24/7 Support</h3>
                <p style="margin: 0; color: #6b7280;">Dedicated support team ready</p>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const guestBtn = document.getElementById('dd-guests-btn');
    const guestPanel = document.getElementById('dd-guests-panel');
    const guestLabel = document.getElementById('dd-guests-label');
    const guestVal = document.getElementById('val-guests');
    const guestHidden = document.getElementById('guests_hidden');
    const doneBtns = document.querySelectorAll('[data-target="guests"]');
    const doneBtn = document.getElementById('dd-guests-done');

    let guestCount = 1;

    guestBtn.addEventListener('click', () => {
        const isOpen = guestPanel.style.display !== 'none';
        guestPanel.style.display = isOpen ? 'none' : 'block';
        guestBtn.setAttribute('aria-expanded', !isOpen);
    });

    doneBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const action = btn.dataset.action;
            if (action === 'inc' && guestCount < 8) guestCount++;
            if (action === 'dec' && guestCount > 1) guestCount--;
            guestVal.textContent = guestCount;
            guestHidden.value = guestCount;
            guestLabel.textContent = guestCount + ' guest' + (guestCount !== 1 ? 's' : '');
        });
    });

    doneBtn.addEventListener('click', (e) => {
        e.preventDefault();
        guestPanel.style.display = 'none';
        guestBtn.setAttribute('aria-expanded', 'false');
    });

    // Date validation: checkout ≥ checkin
    const checkinInput = document.getElementById('check_in');
    const checkoutInput = document.getElementById('check_out');

    checkinInput?.addEventListener('change', () => {
        if (checkoutInput.value && checkinInput.value >= checkoutInput.value) {
            const nextDay = new Date(checkinInput.value);
            nextDay.setDate(nextDay.getDate() + 1);
            checkoutInput.value = nextDay.toISOString().split('T')[0];
        }
    });
});
</script>
