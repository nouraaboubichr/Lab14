package com.example.product;

import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.get;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.AutoConfigureMockMvc;
import org.springframework.boot.test.context.SpringBootTest;
import org.springframework.test.web.servlet.MockMvc;

@SpringBootTest
@AutoConfigureMockMvc
class ProductControllerTest {
    @Autowired MockMvc mvc;
    @Autowired ProductRepository repo;

    @Test void shouldReturnAll() throws Exception {
        repo.save(new Product("Clavier", 79.99));
        mvc.perform(get("/api/products")).andExpect(status().isOk()).andExpect(jsonPath("$[0].id").exists());
    }
}
