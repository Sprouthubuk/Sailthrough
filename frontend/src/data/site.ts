export const site = {
  name: 'Sail Through Driving School',
  phoneDisplay: '07725 611 476',
  phoneHref: 'tel:+447725611476',
  whatsapp: 'https://wa.me/447725611476',
  email: 'info@sailthroughdriving.com',
  // Social profile URLs, once confirmed. The addresses carried over from the old site did not exist.
  social: [] as string[],
};

export const nav = [
  { label: 'Home', href: '/' },
  { label: 'About', href: '/about/' },
  { label: 'Lessons', href: '/driving-lessons/' },
  { label: 'Areas', href: '/areas/' },
  { label: 'Reviews', href: '/reviews/' },
  { label: 'FAQ', href: '/faq/' },
  { label: 'Contact', href: '/contact/' },
];

export const hampshire = ['Lymington', 'New Milton', 'Bashley', 'Brockenhurst', 'Sway', 'Bransgore', 'Southampton', 'Totton', 'Romsey'];
export const dorset = ['Highcliffe', 'Christchurch', 'Bournemouth'];

// Keep in step with config/sailthrough.php in the Laravel app.
export const areas = [...hampshire, ...dorset];
