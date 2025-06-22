#!/bin/bash

# Root directory
ROOT="src"

echo "Creating response-builder package structure..."

# Define directories
DIRS=(
  "$ROOT/Config"
  "$ROOT/Constants"
  "$ROOT/Contracts"
  "$ROOT/Facades"
  "$ROOT/Http/Controllers"
  "$ROOT/Providers"
  "$ROOT/Services"
  "$ROOT/Traits"
)

# Create directories
for dir in "${DIRS[@]}"; do
  mkdir -p "$dir"
  echo "Created directory: $dir"
done

# Create empty placeholder files
touch "$ROOT/Config/Resourceservice.php"
touch "$ROOT/Constants/ApiCodes.php"
touch "$ROOT/Contracts/ResourceServiceInterface.php"
touch "$ROOT/Facades/ResponseBuilder.php"
touch "$ROOT/Http/Controllers/ResourceController.php"
touch "$ROOT/Providers/ResourceServiceProvider.php"
touch "$ROOT/Services/ResourceService.php"
touch "$ROOT/Services/ResourceControllerService.php"
touch "$ROOT/Traits/ResponseHelperTrait.php"
touch "$ROOT/Traits/FuzzySearchTrait.php"

echo "All files created. ✅"

# Optional: Open structure in VS Code
# code .

