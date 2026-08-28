import './bootstrap';
import '../css/app.css';

import theme from '@/theme';

import { createInertiaApp } from '@inertiajs/react';
import { MantineProvider } from '@mantine/core';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
  pages: './Pages',
  title: title => `${title} - ${appName}`,
  progress: {
    color: '#4B5563',
  },
  withApp: app => <MantineProvider theme={theme}>{app}</MantineProvider>,
});
