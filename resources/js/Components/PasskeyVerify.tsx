import { router } from '@inertiajs/react';
import { usePasskeyVerify } from '@laravel/passkeys/react';
import { Button, Divider, InputError } from '@mantine/core';
import React from 'react';
import { dashboard } from '@/wayfinder/routes';
import { login, loginOptions } from '@/wayfinder/routes/passkey';

interface Props {
  label?: string;
  loadingLabel?: string;
  separator?: string;
}

export default function PasskeyVerify({
  label = 'Sign in with a passkey',
  loadingLabel = 'Authenticating...',
  separator = 'Or continue with email',
}: Props) {
  const { verify, isLoading, error, isSupported } = usePasskeyVerify({
    routes: {
      options: loginOptions.url(),
      submit: login.url(),
    },
    onSuccess: response => router.visit(response.redirect ?? dashboard.url()),
  });

  if (!isSupported) {
    return null;
  }

  return (
    <div className="mb-6">
      <Button
        type="button"
        variant="outline"
        fullWidth
        onClick={verify}
        loading={isLoading}
        leftSection={
          <svg
            className="h-4 w-4"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            strokeWidth="1.5"
            stroke="currentColor"
          >
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"
            />
          </svg>
        }
      >
        {isLoading ? loadingLabel : label}
      </Button>

      {error ? (
        <InputError className="mt-2 text-center">{error}</InputError>
      ) : null}

      <Divider my="lg" label={separator} labelPosition="center" />
    </div>
  );
}
