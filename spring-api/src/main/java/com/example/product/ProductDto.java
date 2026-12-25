package com.example.product;

import jakarta.validation.constraints.*;

public record ProductDto(@NotBlank String name, @NotNull @PositiveOrZero Double price) {}
