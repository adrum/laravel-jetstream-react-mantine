import {
  Anchor,
  Button,
  Checkbox,
  JsonInput,
  Menu,
  MultiSelect,
  NativeSelect,
  NumberInput,
  PasswordInput,
  Select,
  TextInput,
  Textarea,
  createTheme,
  virtualColor,
} from '@mantine/core';
import { DateTimePicker } from '@mantine/dates';

import { Link } from '@inertiajs/react';
import '@mantine/core/styles.css';
import '@mantine/dates/styles.css';
import '@mantine/notifications/styles.css';

const InputStyles = {
  label: {
    color: 'var(--foreground)',
  },
  input: {
    color: 'var(--foreground)',
    backgroundColor: 'transparent',
  },
};

const theme = createTheme({
  primaryColor: 'indigo',
  colors: {
    primary: virtualColor({
      name: 'primary',
      dark: 'white',
      light: 'purple',
    }),
  },

  defaultRadius: 'md',

  components: {
    Anchor: Anchor.extend({
      // Mantine types defaultProps from the component's own props, which omit
      // the polymorphic `component` prop, so it has to be asserted in.
      defaultProps: {
        component: Link,
        underline: 'always',
        classNames: {
          root: 'text-foreground! hover:text-accent',
        },
      } as Parameters<typeof Anchor.extend>[0]['defaultProps'],
    }),
    Button: Button.extend({
      defaultProps: {
        size: 'sm',
        classNames: {
          root: 'rounded-full',
        },
      },
    }),
    TextInput: TextInput.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    PasswordInput: PasswordInput.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    Textarea: Textarea.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    JsonInput: JsonInput.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    DateTimePicker: DateTimePicker.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    NumberInput: NumberInput.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    NativeSelect: NativeSelect.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    Select: Select.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          ...InputStyles,
        },
      },
    }),
    MultiSelect: MultiSelect.extend({
      defaultProps: {
        size: 'sm',
        classNames: {
          input: 'border-0',
          pill: 'border border-gray-800',
        },
      },
    }),
    Checkbox: Checkbox.extend({
      defaultProps: {
        size: 'sm',
        styles: {
          label: {
            color: 'var(--foreground)',
          },
        },
      },
    }),
    Menu: Menu.extend({
      defaultProps: {
        classNames: {
          item: 'bg-background hover:bg-muted!',
          label: 'text-foreground',
          itemLabel: 'text-foreground',
        },
        styles: {
          dropdown: {
            // backgroundColor: 'var(--background)',
            // border: 'var(--border)',
          },
          divider: {
            // borderColor: 'var(--border)',
          },
          item: {
            background: 'transparent',
          },
        },
      },
    }),
  },
});

export default theme;
