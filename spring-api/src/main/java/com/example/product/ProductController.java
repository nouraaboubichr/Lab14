package com.example.product;

import io.swagger.v3.oas.annotations.Operation;
import io.swagger.v3.oas.annotations.responses.ApiResponse;
import jakarta.validation.Valid;
import java.util.List;
import org.springframework.http.*;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/products")
public class ProductController {
    private final ProductRepository repo;
    public ProductController(ProductRepository repo) { this.repo = repo; }

    @Operation(summary = "Liste des produits")
    @GetMapping
    public List<Product> getAll() { return repo.findAll(); }

    @Operation(summary = "Détail d'un produit")
    @ApiResponse(responseCode = "200", description = "Produit trouvé")
    @ApiResponse(responseCode = "404", description = "Produit introuvable")
    @GetMapping("/{id}")
    public ResponseEntity<Product> get(@PathVariable Long id) { return ResponseEntity.of(repo.findById(id)); }

    @Operation(summary = "Créer un produit")
    @ApiResponse(responseCode = "201", description = "Produit créé")
    @ApiResponse(responseCode = "400", description = "Requête invalide")
    @PostMapping
    public ResponseEntity<Product> create(@Valid @RequestBody ProductDto dto) {
        return ResponseEntity.status(HttpStatus.CREATED).body(repo.save(new Product(dto.name(), dto.price())));
    }
}
