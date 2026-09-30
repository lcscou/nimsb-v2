#!/bin/sh
set -eu

if [ "${SMTP_ENABLED:-0}" = "1" ]; then
    : "${SMTP_HOST:?SMTP_HOST is required when SMTP is enabled}"
    : "${SMTP_PORT:=587}"
    : "${SMTP_FROM:?SMTP_FROM is required when SMTP is enabled}"
    : "${SMTP_USER:?SMTP_USER is required when SMTP is enabled}"

    if [ ! -r /run/secrets/smtp_password ]; then
        echo "SMTP password secret is missing or unreadable" >&2
        exit 1
    fi

    envsubst '${SMTP_HOST} ${SMTP_PORT} ${SMTP_FROM} ${SMTP_USER}' \
        < /etc/msmtprc.production.template > /etc/msmtprc
    chmod 644 /etc/msmtprc
fi

exec /usr/local/bin/docker-entrypoint.sh "$@"