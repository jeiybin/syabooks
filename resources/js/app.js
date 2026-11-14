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
