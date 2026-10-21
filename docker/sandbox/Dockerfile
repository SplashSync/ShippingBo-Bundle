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
# This image is based on splashsync/openapi-sandbox:2.0 and bakes in the same
# files docker/sandbox.yml mounts as volumes for local development, so the
# sandbox can run as a GitLab CI service (services cannot mount volumes).
#
# Schema update & data migrations still run on startup (docker-entrypoint).
#
# No RUN instruction on purpose: the CI runner rejects them on plain builds,
# COPY only layers build everywhere with a simple `docker build`.
################################################################################

FROM splashsync/openapi-sandbox:2.0

################################################################################
# Copy Custom Entity Definitions
COPY Entity/ /srv/api/src/Entity/

################################################################################
# Copy Custom Controllers
COPY Controller/ /srv/api/src/Controller/

################################################################################
# Copy Custom Serializer
COPY Serializer/ /srv/api/src/Serializer/

################################################################################
# Copy Data Migrations
COPY Migrations/ /srv/api/migrations/

################################################################################
# Copy Custom Configuration
COPY shippingbo.yml /srv/api/config/packages/shippingbo.yml
