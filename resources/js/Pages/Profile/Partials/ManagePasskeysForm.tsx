import { router } from '@inertiajs/react';
import { usePasskeyRegister } from '@laravel/passkeys/react';
import {
  Badge,
  Button,
  Group,
  InputError,
  InputLabel,
  Text,
  TextInput,
} from '@mantine/core';
import React, { useState } from 'react';
import ActionSection from '@/Components/ActionSection';
import ConfirmsPassword from '@/Components/ConfirmsPassword';
import useRoute from '@/Hooks/useRoute';
import { Passkey } from '@/types';

interface Props {
  passkeys: Passkey[];
}

/**
 * Guess a friendly default name for the passkey from the user agent so people
 * can tell their devices apart without having to think of a name themselves.
 */
function suggestPasskeyName() {
  if (typeof navigator === 'undefined') {
    return '';
  }

  const agent = navigator.userAgent;

  const browser = [
    { pattern: /Edg|Edge/, name: 'Edge' },
    { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
    { pattern: /Firefox|FxiOS/, name: 'Firefox' },
    { pattern: /Chrome|CriOS/, name: 'Chrome' },
    { pattern: /Safari/, name: 'Safari' },
  ].find(({ pattern }) => pattern.test(agent))?.name;

  const platform = [
    { pattern: /iPhone/, name: 'iPhone' },
    { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
    { pattern: /Android/, name: 'Android' },
    { pattern: /Mac/, name: 'Mac' },
    { pattern: /Windows/, name: 'Windows' },
  ].find(({ pattern }) => pattern.test(agent))?.name;

  return [browser, platform].filter(Boolean).join(' on ');
}

export default function ManagePasskeysForm({ passkeys }: Props) {
  const route = useRoute();
  const [registering, setRegistering] = useState(false);
  const [name, setName] = useState(suggestPasskeyName);
  const [deletingId, setDeletingId] = useState<number | null>(null);

  const { register, isLoading, error, isSupported } = usePasskeyRegister({
    routes: {
      options: route('passkey.registration-options'),
      submit: route('passkey.store'),
    },
    onSuccess() {
      setRegistering(false);
      setName(suggestPasskeyName());
      router.reload({ only: ['passkeys'] });
    },
  });

  function startRegistering() {
    setName(suggestPasskeyName());
    setRegistering(true);
  }

  function onSubmit(e: React.FormEvent) {
    e.preventDefault();

    if (name.trim()) {
      register(name.trim());
    }
  }

  function deletePasskey(passkey: Passkey) {
    setDeletingId(passkey.id);

    router.delete(route('passkey.destroy', [passkey.id]), {
      preserveScroll: true,
      onFinish: () => setDeletingId(null),
    });
  }

  return (
    <ActionSection
      title={'Passkeys'}
      description={
        'Sign in with your fingerprint, face, or screen lock instead of a password.'
      }
    >
      {isSupported ? (
        <>
          <Text size="sm" c="dimmed" className="max-w-xl">
            Passkeys are stored on your device and cannot be guessed, leaked, or
            reused on another site.
          </Text>

          {passkeys.length > 0 ? (
            <div className="mt-5 divide-y divide-gray-200 dark:divide-gray-700 border-t border-b border-gray-200 dark:border-gray-700">
              {passkeys.map(passkey => (
                <Group justify="space-between" py="md" key={passkey.id}>
                  <div>
                    <Group gap="xs">
                      <Text size="sm" fw={500}>
                        {passkey.name}
                      </Text>

                      {passkey.authenticator ? (
                        <Badge variant="light" size="sm">
                          {passkey.authenticator}
                        </Badge>
                      ) : null}
                    </Group>

                    <Text size="xs" c="dimmed" mt={4}>
                      Added {passkey.created_at_diff}
                      {passkey.last_used_at_diff
                        ? ` / Last used ${passkey.last_used_at_diff}`
                        : ' / Never used'}
                    </Text>
                  </div>

                  <ConfirmsPassword
                    title="Remove Passkey"
                    content="For your security, please confirm your password to remove this passkey."
                    button="Remove"
                    onConfirm={() => deletePasskey(passkey)}
                  >
                    <Button color="red" loading={deletingId === passkey.id}>
                      Remove
                    </Button>
                  </ConfirmsPassword>
                </Group>
              ))}
            </div>
          ) : (
            <div className="mt-5 rounded-lg border border-dashed border-gray-300 dark:border-gray-700 px-4 py-6 text-center">
              <Text size="sm" c="dimmed">
                You have not added any passkeys yet.
              </Text>
            </div>
          )}

          {registering ? (
            <form onSubmit={onSubmit} className="mt-5">
              <InputLabel htmlFor="passkey_name">Passkey name</InputLabel>

              <TextInput
                id="passkey_name"
                type="text"
                className="mt-1 block w-3/4"
                placeholder="e.g. MacBook Pro"
                description="A name helps you recognize this passkey later."
                value={name}
                onChange={e => setName(e.currentTarget.value)}
                autoFocus
              />

              {error ? <InputError className="mt-2">{error}</InputError> : null}

              <Group mt="lg">
                <Button
                  type="submit"
                  loading={isLoading}
                  disabled={!name.trim()}
                >
                  Register Passkey
                </Button>

                <Button
                  type="button"
                  variant="outline"
                  onClick={() => setRegistering(false)}
                >
                  Cancel
                </Button>
              </Group>
            </form>
          ) : (
            <div className="mt-5">
              <ConfirmsPassword
                title="Add Passkey"
                content="For your security, please confirm your password to add a passkey."
                button="Continue"
                onConfirm={startRegistering}
              >
                <Button type="button" variant="outline">
                  Add Passkey
                </Button>
              </ConfirmsPassword>
            </div>
          )}
        </>
      ) : (
        <Text size="sm" c="dimmed" className="max-w-xl">
          This browser does not support passkeys.
        </Text>
      )}
    </ActionSection>
  );
}
