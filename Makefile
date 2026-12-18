### ——————————————————————————————————————————————————————————————————
### —— Splash ShippingBo Connector Makefile
### ——————————————————————————————————————————————————————————————————

APP_CONTAINER ?= "toolkit"

include vendor/badpixxel/php-sdk/make/sdk.mk

################################################################################
# Containers where the code is executed: composer, grumphp & phpunit run there
CODE_SERVICES ?= php-8.3

COMMAND ?= echo "No command given"
COLOR_CYAN := $(shell tput setaf 6)
COLOR_RESET := $(shell tput sgr0)

.PHONY: upgrade
upgrade:	## Update Composer Dependencies in All Code Containers
	$(MAKE) up
	$(MAKE) all COMMAND="composer update -q || composer update"

.PHONY: verify
verify:		## Verify Code & Run Tests in All Code Containers
	$(MAKE) up
	$(MAKE) all COMMAND="composer update -q || composer update"
	$(MAKE) all COMMAND="php vendor/bin/grumphp run --testsuite=travis"
	$(MAKE) all COMMAND="php vendor/bin/grumphp run --testsuite=csfixer"
	$(MAKE) all COMMAND="php vendor/bin/grumphp run --testsuite=phpstan"
	$(MAKE) all COMMAND="php vendor/bin/phpunit"

.PHONY: test
test:		## Execute Functional Tests in All Code Containers
	$(MAKE) up
	$(MAKE) all COMMAND="php vendor/bin/phpunit"

.PHONY: phpstan
phpstan:	## Execute PhpStan in All Code Containers
	$(MAKE) all COMMAND="php vendor/bin/grumphp run --testsuite=phpstan"

.PHONY: reload
reload:		## Clear Toolkit Cache
	docker compose exec toolkit rm -Rf var/cache/*
	docker compose exec toolkit bin/console cache:clear --no-debug

.PHONY: sandbox
sandbox:	## Rebuild the ShippingBo Api Sandbox Image
	docker compose build sandbox
	docker compose up -d sandbox

.PHONY: bridge
bridge:		## Build the ShippingBo Splx Bridge in dist/
	php -d phar.readonly=0 vendor/bin/bridge-builder

.PHONY: bridge-dev
bridge-dev:	## Build the ShippingBo Bridge as a debuggable build dir
	php -d phar.readonly=0 vendor/bin/bridge-builder --native --dev

.PHONY: manifest
manifest: 	## Build Connector Manifests (splash.json / splash.yml / swagger.json)
	php bin/console splash:server:manifest
	php bin/console splash:server:swagger

.PHONY: connect
connect:	## Run Connect Test against the ShippingBo Sandbox
	docker compose exec toolkit bin/console splash:server:connect --ws=ThisIsSandBoxWsId

.PHONY: tunnel
tunnel:		## Start Cloudflare tunnel to the toolkit container (profile "tunnel")
	docker compose --profile tunnel up -d cloudflared
	@sleep 5
	@$(MAKE) -s tunnel-url

.PHONY: tunnel-stop
tunnel-stop:	## Stop the Cloudflare tunnel
	docker compose stop cloudflared
	docker compose rm -f cloudflared

.PHONY: tunnel-logs
tunnel-logs:	## Follow Cloudflare tunnel logs
	docker compose logs -f cloudflared

.PHONY: tunnel-url
tunnel-url:	## Print the public tunnel url
	@URL=$$(docker compose logs cloudflared 2>/dev/null \
		| grep -oE 'hostname[^a-zA-Z0-9]+[a-zA-Z0-9.-]+' | tail -1 | grep -oE '[a-zA-Z0-9.-]+$$'); \
		if [ -n "$$URL" ]; then echo "https://$$URL"; else echo "Tunnel not running. Try: make tunnel"; fi

.PHONY: all
all: # Execute a Command in All Code Containers
	@$(foreach service,$(CODE_SERVICES), \
		set -e; \
		echo "$(COLOR_CYAN) >> Executing '$(COMMAND)' in container: $(service) $(COLOR_RESET)"; \
		docker compose exec $(service) sh -c "$(COMMAND)"; \
	)
