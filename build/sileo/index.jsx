import { createRoot } from 'react-dom/client';
import { Toaster, sileo } from 'sileo';

const host = document.createElement('div');
host.id = 'notices';
document.body.append(host);
// Sileo's "light" theme is the dark notice made for light pages.
createRoot(host).render(<Toaster position="top-center" theme="light" />);

const headings = { success: 'Success', error: 'Error' };
let serial = 0;

/**
 * Show a notice.
 *
 * type    'success' or 'error'
 * text    the message; a long one goes under a heading, since the top holds one line
 * id      a notice with the same id takes the place of the one on screen
 * action  optional button, { label, run }; the notice then stays until it is closed
 */
export function show({ type, text, id = `notice-${++serial}`, action }) {
    const long = text.length > 32;
    const duration = action ? null : type === 'error' ? 7000 : 3000;
    sileo.show({
        id, type, duration,
        position: 'top-center',
        title: long ? headings[type] : text,
        description: long ? text : undefined,
        button: action && { title: action.label, onClick: action.run },
        autopilot: { expand: 150, collapse: duration ? duration - 600 : undefined },
    });
}
