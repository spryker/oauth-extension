<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthExtension\Dependency\Plugin;

use DateInterval;
use Generated\Shared\Transfer\OauthGrantTypeConfigurationTransfer;
use League\OAuth2\Server\Grant\GrantTypeInterface;

/**
 * Implement this when a grant type needs the dependencies of its own module to be built.
 */
interface OauthGrantTypeBuilderPluginInterface
{
    /**
     * Specification:
     * - Builds the grant type described by the given grant type configuration.
     * - Called once per token request whose grant type configuration names this plugin's class in OauthGrantTypeConfigurationTransfer.builderFullyQualifiedClassName, before the Oauth module processes that request with the returned grant type.
     * - The returned League grant type must also implement `\Spryker\Zed\Oauth\Business\Model\League\Grant\GrantTypeInterface`; the Oauth module rejects any other grant type with an exception.
     *
     * @api
     */
    public function buildGrant(
        OauthGrantTypeConfigurationTransfer $oauthGrantTypeConfigurationTransfer,
        DateInterval $refreshTokenTimeToLive
    ): GrantTypeInterface;
}
