<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthExtension\Dependency\Plugin;

use Generated\Shared\Transfer\OauthIdentityProviderAuthenticationRequestTransfer;
use Generated\Shared\Transfer\OauthIdentityProviderAuthenticationResponseTransfer;

/**
 * Use this plugin to prove an authorization code of an external identity provider for the `identity_provider` grant.
 * The grant gives the user provider plugins only the resource owner that the plugin returns, so the plugin is the only proof of that identity.
 */
interface OauthIdentityProviderAuthenticatorPluginInterface
{
    /**
     * Specification:
     * - Returns true if the plugin serves `OauthIdentityProviderAuthenticationRequestTransfer.requestApplication`.
     *
     * @api
     */
    public function isApplicable(
        OauthIdentityProviderAuthenticationRequestTransfer $oauthIdentityProviderAuthenticationRequestTransfer
    ): bool;

    /**
     * Specification:
     * - Requires `OauthIdentityProviderAuthenticationRequestTransfer.identityProvider`, `.code`, `.codeVerifier` and `.redirectUri`.
     * - Checks the identity provider and the redirect URI, then exchanges the authorization code at the identity provider.
     * - Returns `isSuccessful=true` with the `resourceOwner` of the identity on success.
     * - Returns `isSuccessful=false` when a check or the exchange fails.
     * - Does not resolve, create or link a customer or a user; the user provider plugins of the grant do that.
     *
     * @api
     */
    public function authenticate(
        OauthIdentityProviderAuthenticationRequestTransfer $oauthIdentityProviderAuthenticationRequestTransfer
    ): OauthIdentityProviderAuthenticationResponseTransfer;
}
