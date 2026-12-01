import {
    createIcons,
    ArrowLeft,
    ArrowRight,
    BookOpenCheck,
    BookOpen,
    Boxes,
    CreditCard,
    Heart,
    House,
    LibraryBig,
    LayoutDashboard,
    LogOut,
    MapPin,
    Menu,
    Minus,
    Package,
    Pencil,
    Plus,
    Save,
    Search,
    ShieldCheck,
    ShoppingBag,
    ShoppingCart,
    Sparkles,
    Star,
    Trash2,
    TriangleAlert,
    Truck,
    User,
    Users,
    X,
} from 'lucide';

createIcons({
    icons: {
        ArrowLeft,
        ArrowRight,
        BookOpenCheck,
        BookOpen,
        Boxes,
        CreditCard,
        Heart,
        House,
        LibraryBig,
        LayoutDashboard,
        LogOut,
        MapPin,
        Menu,
        Minus,
        Package,
        Pencil,
        Plus,
        Save,
        Search,
        ShieldCheck,
        ShoppingBag,
        ShoppingCart,
        Sparkles,
        Star,
        Trash2,
        TriangleAlert,
        Truck,
        User,
        Users,
        X,
    },
    attrs: {
        'stroke-width': 1.8,
    },
});

const profileEditButton = document.querySelector('[data-profile-edit-button]');
const profileEditForm = document.querySelector('[data-profile-edit-form]');
const profileDetails = document.querySelector('[data-profile-details]');
const profileEditCancel = document.querySelector('[data-profile-edit-cancel]');

const setProfileEditing = (editing) => {
    if (!profileEditForm) {
        return;
    }

    profileEditForm.classList.toggle('is-editing', editing);
    profileEditForm.closest('.personal-card')?.classList.toggle('is-editing', editing);

    profileEditForm.querySelectorAll('.profile-inline-input').forEach((input) => {
        input.readOnly = !editing;

        if (!editing) {
            input.value = input.dataset.originalValue || '';
        }
    });

    if (editing) {
        profileEditButton?.setAttribute('aria-expanded', 'true');
        if (profileEditButton) {
            profileEditButton.textContent = 'Sedang mengedit';
            profileEditButton.disabled = true;
        }
        profileEditForm.querySelector('input')?.focus();
    } else {
        profileEditButton?.setAttribute('aria-expanded', 'false');
        if (profileEditButton) {
            profileEditButton.textContent = 'Edit profil';
            profileEditButton.disabled = false;
        }
    }
};

profileEditButton?.addEventListener('click', () => setProfileEditing(true));
profileEditCancel?.addEventListener('click', () => setProfileEditing(false));

if (profileEditForm?.classList.contains('is-editing')) {
    setProfileEditing(true);
}

const addressFormCard = document.querySelector('[data-address-form-card]');
const addressForm = document.querySelector('[data-address-form]');

if (addressFormCard && addressForm) {
    const regionError = addressForm.querySelector('[data-region-error]');
    const provinceSelect = addressForm.querySelector('[data-region="province"]');
    const citySelect = addressForm.querySelector('[data-region="city"]');
    const districtSelect = addressForm.querySelector('[data-region="district"]');
    const villageSelect = addressForm.querySelector('[data-region="village"]');
    const postalCodeInput = addressForm.querySelector('[data-postal-code]');
    const editingAddressId = addressForm.querySelector('[data-editing-address-id]');
    const regionSelects = [provinceSelect, citySelect, districtSelect, villageSelect].filter(Boolean);
    const addressFieldNames = [
        'recipient_name',
        'phone',
        'province',
        'city',
        'district',
        'village',
        'postal_code',
        'street_name',
        'building_name',
        'house_number',
        'rt',
        'rw',
        'note',
    ];

    const resetRegionSelect = (select, placeholder, disabled = true) => {
        if (!select) {
            return;
        }

        select.replaceChildren(new Option(placeholder, ''));
        select.disabled = disabled;
        const idField = addressForm.querySelector(`[data-region-id="${select.dataset.region}"]`);
        if (idField) {
            idField.value = '';
        }
    };

    const syncRegionId = (select) => {
        const idField = addressForm.querySelector(`[data-region-id="${select.dataset.region}"]`);
        if (idField) {
            idField.value = select.selectedOptions[0]?.dataset.id || '';
        }
    };

    const loadRegionOptions = async (select, url, placeholder, initialName = '') => {
        resetRegionSelect(select, 'Memuat...', true);
        const response = await fetch(url, { headers: { Accept: 'application/json' } });

        if (!response.ok) {
            throw new Error('Data wilayah tidak dapat dimuat. Coba lagi.');
        }

        const regions = await response.json();
        resetRegionSelect(select, placeholder, false);
        select.regionData = regions;

        regions.forEach((region) => {
            const option = new Option(region.name, region.name);
            option.dataset.id = region.id;
            if (region.name.toLocaleLowerCase() === initialName.toLocaleLowerCase()) {
                option.selected = true;
            }
            select.add(option);
        });

        syncRegionId(select);
        return regions.find((region) => region.name.toLocaleLowerCase() === initialName.toLocaleLowerCase());
    };

    const regionUrl = (select, parentId) => select.dataset.urlTemplate.replace('__id__', encodeURIComponent(parentId));
    const showRegionError = (error) => {
        if (regionError) {
            regionError.textContent = error.message || 'Data wilayah tidak dapat dimuat. Coba lagi.';
            regionError.hidden = false;
        }
    };

    const clearRegionError = () => {
        if (regionError) {
            regionError.textContent = '';
            regionError.hidden = true;
        }
    };

    const loadProvinceOptions = async (name = '') => loadRegionOptions(
        provinceSelect,
        provinceSelect.dataset.url,
        'Pilih provinsi',
        name,
    );

    const loadCities = async (province, name = '') => loadRegionOptions(
        citySelect,
        regionUrl(citySelect, province.id),
        'Pilih kota/kabupaten',
        name,
    );

    const loadDistricts = async (city, name = '') => loadRegionOptions(
        districtSelect,
        regionUrl(districtSelect, city.id),
        'Pilih kecamatan',
        name,
    );

    const loadVillages = async (district, name = '') => loadRegionOptions(
        villageSelect,
        regionUrl(villageSelect, district.id),
        'Pilih kelurahan/desa',
        name,
    );

    provinceSelect?.addEventListener('change', async () => {
        resetRegionSelect(citySelect, 'Pilih kota/kabupaten');
        resetRegionSelect(districtSelect, 'Pilih kecamatan');
        resetRegionSelect(villageSelect, 'Pilih kelurahan/desa');
        clearRegionError();

        const province = provinceSelect.selectedOptions[0];
        syncRegionId(provinceSelect);
        if (province?.dataset.id) {
            try {
                await loadCities({ id: province.dataset.id });
            } catch (error) {
                showRegionError(error);
            }
        }
    });

    citySelect?.addEventListener('change', async () => {
        resetRegionSelect(districtSelect, 'Pilih kecamatan');
        resetRegionSelect(villageSelect, 'Pilih kelurahan/desa');
        clearRegionError();

        const city = citySelect.selectedOptions[0];
        syncRegionId(citySelect);
        if (city?.dataset.id) {
            try {
                await loadDistricts({ id: city.dataset.id });
            } catch (error) {
                showRegionError(error);
            }
        }
    });

    districtSelect?.addEventListener('change', async () => {
        resetRegionSelect(villageSelect, 'Pilih kelurahan/desa');
        clearRegionError();

        const district = districtSelect.selectedOptions[0];
        syncRegionId(districtSelect);
        if (district?.dataset.id) {
            try {
                await loadVillages({ id: district.dataset.id });
            } catch (error) {
                showRegionError(error);
            }
        }
    });

    villageSelect?.addEventListener('change', () => {
        const village = villageSelect.selectedOptions[0];
        const region = villageSelect.regionData?.find((item) => item.name === village?.value);
        syncRegionId(villageSelect);

        if (region?.postal_code && postalCodeInput) {
            postalCodeInput.value = region.postal_code;
            postalCodeInput.dataset.autoPostalCode = region.postal_code;
        } else if (postalCodeInput?.dataset.autoPostalCode && postalCodeInput.value === postalCodeInput.dataset.autoPostalCode) {
            postalCodeInput.value = '';
            delete postalCodeInput.dataset.autoPostalCode;
        }
    });

    const openAddressForm = async (address = null, updateUrl = null, preserveValues = false) => {
        if (!preserveValues) {
            addressForm.reset();
        }
        addressForm.action = updateUrl || addressForm.dataset.storeUrl || addressForm.action;
        addressForm.querySelector('[data-address-method]').value = address ? 'PATCH' : 'POST';
        addressFormCard.querySelector('#address-form-title').textContent = address ? 'Edit alamat' : 'Tambah alamat';
        if (editingAddressId) {
            editingAddressId.value = address?.id_addresses || '';
        }
        clearRegionError();

        addressFieldNames.forEach((name) => {
            const field = addressForm.elements.namedItem(name);
            if (field && address) {
                field.value = name === 'street_name'
                    ? address.street_name || address.full_address || ''
                    : address[name] || '';
            }
        });
        const defaultCheckbox = addressForm.elements.namedItem('is_default');
        if (defaultCheckbox) {
            defaultCheckbox.checked = Boolean(address?.is_default);
        }

        regionSelects.forEach((select) => resetRegionSelect(select, `Pilih ${select.name === 'province' ? 'provinsi' : select.name === 'city' ? 'kota/kabupaten' : select.name === 'district' ? 'kecamatan' : 'kelurahan/desa'}`, select !== provinceSelect));
        addressFormCard.hidden = false;
        addressFormCard.scrollIntoView({ behavior: 'smooth', block: 'start' });

        try {
            const provinceName = preserveValues ? provinceSelect.dataset.initial : address?.province || '';
            const cityName = preserveValues ? citySelect.dataset.initial : address?.city || '';
            const districtName = preserveValues ? districtSelect.dataset.initial : address?.district || '';
            const villageName = preserveValues ? villageSelect.dataset.initial : address?.village || '';
            const province = await loadProvinceOptions(provinceName);
            if (province) {
                const city = await loadCities(province, cityName);
                if (city) {
                    const district = await loadDistricts(city, districtName);
                    if (district) {
                        await loadVillages(district, villageName);
                    }
                }
            }
        } catch (error) {
            showRegionError(error);
        }
    };

    document.querySelector('[data-address-add]')?.addEventListener('click', () => openAddressForm());
    document.querySelectorAll('[data-address-edit]').forEach((button) => {
        button.addEventListener('click', () => {
            openAddressForm(JSON.parse(button.dataset.address), button.dataset.updateUrl);
        });
    });

    document.querySelectorAll('[data-address-cancel]').forEach((button) => {
        button.addEventListener('click', () => {
            addressFormCard.hidden = true;
            addressForm.reset();
            addressForm.action = addressForm.dataset.storeUrl || addressForm.action;
            addressForm.querySelector('[data-address-method]').value = 'POST';
            addressFormCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    addressForm.addEventListener('submit', (event) => {
        if (regionSelects.some((select) => select.disabled || !select.value)) {
            event.preventDefault();
            if (regionError) {
                regionError.textContent = 'Pilih provinsi, kota/kabupaten, kecamatan, dan kelurahan/desa.';
                regionError.hidden = false;
            }
        }
    });

    if (addressFormCard.dataset.openOnLoad === 'true') {
        const editButton = [...document.querySelectorAll('[data-address-edit]')]
            .find((button) => JSON.parse(button.dataset.address).id_addresses === Number(addressFormCard.dataset.editAddressId));

        if (editButton) {
            openAddressForm(JSON.parse(editButton.dataset.address), editButton.dataset.updateUrl, true);
        } else {
            openAddressForm(null, null, true);
        }
    }
}

document.querySelectorAll('[data-checkout-address-select]').forEach((select) => {
    select.addEventListener('change', () => {
        const address = select.selectedOptions[0]?.dataset.address;
        if (!address) {
            return;
        }
        const shippingAddress = JSON.parse(address);
        ['recipient_name', 'phone', 'address'].forEach((name) => {
            const field = document.querySelector(`[name="${name}"]`);
            if (field) {
                field.value = shippingAddress[name] || '';
            }
        });
    });
});

document.querySelectorAll('[data-book-action-toast]').forEach((toast) => {
    const dismiss = () => {
        if (toast.classList.contains('is-leaving')) {
            return;
        }

        toast.classList.add('is-leaving');
        window.setTimeout(() => toast.remove(), 200);
    };

    const dismissButton = toast.querySelector('[data-toast-dismiss]');

    if (dismissButton) {
        dismissButton.addEventListener('click', dismiss);
    }

    window.setTimeout(dismiss, 5000);
});

const formatRupiah = (value) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
}).format(value).replace(/\s/g, ' ');

const cartSection = document.querySelector('.cart-section');

if (cartSection) {
    const cartItemsContainer = cartSection.querySelector('.cart-items');
    const cartLayout = cartSection.querySelector('.cart-layout');
    const cartHeadingCount = cartSection.querySelector('.cart-page-heading p');
    const cartSummaryTotal = cartSection.querySelector('.cart-summary strong');
    const confirmationMessage = 'Apakah Anda yakin ingin menghapus produk ini dari keranjang?';

    const refreshCartTotals = () => {
        const remainingItems = [...cartSection.querySelectorAll('[data-cart-item]')];
        const itemCount = remainingItems.reduce((total, item) => {
            return total + Number(item.dataset.quantity || 0);
        }, 0);
        const cartTotal = remainingItems.reduce((total, item) => {
            return total + (Number(item.dataset.price || 0) * Number(item.dataset.quantity || 0));
        }, 0);

        if (cartHeadingCount) {
            cartHeadingCount.textContent = `${itemCount} Barang`;
        }
        if (cartSummaryTotal) {
            cartSummaryTotal.textContent = formatRupiah(cartTotal);
        }
    };

    const showEmptyCart = () => {
        if (cartLayout) {
            cartLayout.remove();
        }
        if (!cartSection.querySelector('.cart-empty-state')) {
            cartSection.insertAdjacentHTML('beforeend', `
                <div class="cart-empty-state">
                    <i data-lucide="shopping-cart" aria-hidden="true"></i>
                    <strong>Keranjang kamu masih kosong</strong>
                    <span>Tambahkan buku yang ingin dibeli ke keranjang.</span>
                    <a href="/#koleksi">Jelajahi katalog</a>
                </div>
            `);
            createIcons({ icons: { ShoppingCart }, attrs: { 'stroke-width': 1.8 } });
        }
    };

    const updateQuantity = async (article, quantity) => {
        const form = article.querySelector('[data-cart-update-form]');
        const input = article.querySelector('[data-cart-quantity]');
        const increment = article.querySelector('[data-cart-increment]');
        const decrement = article.querySelector('[data-cart-decrement]');

        if (!form || !input) {
            return;
        }

        form.querySelectorAll('button').forEach((button) => {
            button.disabled = true;
        });

        try {
            const formData = new FormData(form);
            formData.set('quantity', String(quantity));
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                },
                body: formData,
            });
            const data = await response.json();

            if (!response.ok) {
                window.alert(data.message || 'Jumlah keranjang gagal diperbarui.');
                return;
            }

            article.dataset.quantity = String(quantity);
            input.value = String(quantity);

            const subtotal = article.querySelector('[data-cart-subtotal]');
            if (subtotal) {
                subtotal.textContent = `Subtotal ${formatRupiah(Number(article.dataset.price) * quantity)}`;
            }

            if (increment) {
                increment.disabled = quantity >= Number(article.dataset.stock);
            }
            refreshCartTotals();
        } catch {
            window.alert('Jumlah keranjang gagal diperbarui.');
        } finally {
            form.querySelectorAll('button').forEach((button) => {
                button.disabled = false;
            });
            if (decrement) {
                decrement.disabled = false;
            }
            if (increment) {
                increment.disabled = quantity >= Number(article.dataset.stock);
            }
        }
    };

    cartSection.querySelectorAll('[data-cart-item]').forEach((article) => {
        const increment = article.querySelector('[data-cart-increment]');
        const decrement = article.querySelector('[data-cart-decrement]');

        increment?.addEventListener('click', () => {
            const quantity = Number(article.dataset.quantity);
            const stock = Number(article.dataset.stock);
            if (quantity < stock) {
                updateQuantity(article, quantity + 1);
            }
        });

        decrement?.addEventListener('click', () => {
            const quantity = Number(article.dataset.quantity);
            if (quantity > 1) {
                updateQuantity(article, quantity - 1);
                return;
            }

            if (window.confirm(confirmationMessage)) {
                deleteCartItem(article);
            }
        });

        const deleteForm = article.querySelector('[data-cart-delete-form]');
        deleteForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            if (window.confirm(confirmationMessage)) {
                deleteCartItem(article);
            }
        });
    });

    const deleteCartItem = async (article) => {
        const form = article.querySelector('[data-cart-delete-form]');
        if (!form) {
            return;
        }

        form.querySelectorAll('button').forEach((button) => {
            button.disabled = true;
        });

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                },
                body: new URLSearchParams({
                    '_token': form.querySelector('[name="_token"]').value,
                    '_method': 'DELETE',
                }),
            });
            const data = await response.json();

            if (!response.ok) {
                window.alert(data.message || 'Produk gagal dihapus dari keranjang.');
                return;
            }

            article.remove();
            refreshCartTotals();
            if (!cartItemsContainer?.querySelector('[data-cart-item]')) {
                showEmptyCart();
            }
        } catch {
            window.alert('Produk gagal dihapus dari keranjang.');
        }
    };
};
