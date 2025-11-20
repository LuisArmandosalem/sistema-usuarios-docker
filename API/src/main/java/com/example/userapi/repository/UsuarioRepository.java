package com.example.userapi.repository;

import com.example.userapi.model.Usuario;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import java.util.List;

@Repository
public interface UsuarioRepository extends JpaRepository<Usuario, Long> {
    
    // Buscar por nombre
    List<Usuario> findByNombreContainingIgnoreCase(String nombre);
    
    // Buscar por apellido
    List<Usuario> findByApellidoContainingIgnoreCase(String apellido);
    
    // Buscar por nombre completo
    List<Usuario> findByNombreContainingIgnoreCaseOrApellidoContainingIgnoreCase(String nombre, String apellido);
}