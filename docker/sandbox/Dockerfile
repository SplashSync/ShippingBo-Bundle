################################################################################
#
#  This file is part of SplashSync Project.
#
#  Copyright (C) Splash Sync <www.splashsync.com>
#
#  This program is distributed in the hope that it will be useful,
#  but WITHOUT ANY WARRANTY; without even the implied warranty of
#  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
#
#  For the full copyright and license information, please view the LICENSE
#  file that was distributed with this source code.
#
#  @author Bernard Paquier <contact@splashsync.com>
#
################################################################################

################################################################################
# ShippingBo API Sandbox Image for Testing
#
# Based on splashsync/openapi-sandbox:3.0, with the Entities, Controllers and
# configuration that fake the ShippingBo Api V1.
#
# The Api itself stays open, so tests can read it directly. The Oauth2 server
# is still fully working, and an Oauth2 application is registered at startup,
# so the connector Oauth2 flow can be exercised for real.
#
# No RUN instruction on purpose: the CI runner rejects them on plain builds.
# None is needed: on startup, the entrypoint runs composer install (autoloader
# & cache:clear), the schema update and the data migrations.
################################################################################

FROM splashsync/openapi-sandbox:3.0

################################################################################
# Oauth2 Application, Registered at Container Startup
#
# Not secrets: the well known credentials of a throwaway test sandbox.
ENV OAUTH2_CLIENT_ID=ShippingBoSandbox
ENV OAUTH2_CLIENT_SECRET=ShippingBoSandboxSecret
ENV OAUTH2_CLIENT_REDIRECT_URI=http://toolkit.shipping-bo.local/ws/shippingbo

################################################################################
# Copy ShippingBo Api Definitions
COPY Entity/ /app/src/Entity/
COPY Controller/ /app/src/Controller/
COPY Serializer/ /app/src/Serializer/
COPY Migrations/ /app/migrations/
COPY shippingbo.yaml /app/config/packages/shippingbo.yaml
