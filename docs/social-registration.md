# Social registration (Google and LinkedIn)

The existing email/password registration remains unchanged. Google and LinkedIn are opt-in for new customer accounts; admin login is never enabled through social sign-in. Instagram is intentionally excluded because its API is not general-purpose customer authentication.

## Deployment

1. Back up the database. Import `database/migrations/20261229_add_social_identities.sql` once (safe to re-run). Fresh installations use `database/schema.sql`. No existing account is modified.
2. Create a Google Cloud OAuth **Web application** client and configure the consent screen. Register the exact authorized redirect URI:
   `https://papermuglab.com/auth/social/google/callback`.
   Reference: https://developers.google.com/identity/openid-connect/openid-connect
3. In LinkedIn Developers, create/choose an application, request **Sign In with LinkedIn using OpenID Connect**, and set the exact authorized redirect URI:
   `https://papermuglab.com/auth/social/linkedin/callback`.
   Reference: https://learn.microsoft.com/en-us/linkedin/consumer/integrations/self-serve/sign-in-with-linkedin-v2
4. On the server only, in the private .env for the production profile, set the following. Never commit actual credentials, paste them into GitHub, or share them in chat.

```dotenv
OAUTH_GOOGLE_CLIENT_ID_PRODUCTION=
OAUTH_GOOGLE_CLIENT_SECRET_PRODUCTION=
OAUTH_GOOGLE_ENABLED_PRODUCTION=false
OAUTH_LINKEDIN_CLIENT_ID_PRODUCTION=
OAUTH_LINKEDIN_CLIENT_SECRET_PRODUCTION=
OAUTH_LINKEDIN_ENABLED_PRODUCTION=false
```

Set each enabled flag to true only after the migration and provider setup. For staging/local, use _LOCAL keys and the exact configured APP_URL callback instead. HTTPS is required outside localhost/127.0.0.1. PHP curl, OpenSSL and mbstring are required. A provider's buttons stay hidden if the provider is disabled or credentials are missing. Setting the flag false disables both registration and login for the provider; customers can use password reset with their registered email to establish a password.

## Account and data handling

Only the provider, stable subject and local user ID are stored. No tokens, provider picture or social contacts are retained. A verified provider email is mandatory, and a new customer confirms their name and phone number with the existing reCAPTCHA protection before account creation. Existing email addresses are never silently linked: users already registered by password should use their original sign-in method. This release does not migrate the unused legacy google_subject column or implement self-service linking/unlinking. A social account receives an unpredictable random password hash; the existing reset flow can establish a password. Users can return with the same provider. LinkedIn may omit verified email; these users must use password registration instead.

State is session-bound, single-use, and expires after ten minutes; Google additionally uses PKCE and nonce. Both providers' RS256 ID tokens are validated using fixed JWKS endpoints, issuer, audience, expiry and issued time; UserInfo subject must match the signed identity. LinkedIn uses the documented confidential web authorization-code flow. Callbacks are no-store/no-referrer/noindex and no analytics run on auth pages; configure server/proxy access logs to redact callback query strings or omit those paths. No provider authorization or analytics cookie is loaded until the user chooses the social button; existing consent logic remains unchanged.

## Verification

CI tests use a disposable database, locally signed fixture tokens, fake client settings and HTTP redirects without contacting providers. They do not prove live provider app approval or credentials. After deployment in a controlled staging environment, enable one provider at a time and test new account creation, existing email refusal, returning sign-in, password reset, cancellation, unverified/missing email and blocked/locked user rejection. Verify the production migration before enabling each provider.
