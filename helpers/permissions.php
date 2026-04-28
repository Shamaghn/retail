<?php
/**
 * Helper de permisos por perfil
 * Uso: can($perfil, ['Administrador','Agentes'])
 */

/**
 * Verifica si un perfil tiene permiso
 *
 * @param string $perfil        Perfil actual del usuario
 * @param array  $permitidos    Perfiles permitidos
 * @return bool
 */
function can($perfil, array $permitidos = []) : bool
{
    if (empty($perfil)) {
        return false;
    }

    return in_array($perfil, $permitidos, true);
}

/**
 * Verifica si el perfil NO tiene permiso
 *
 * @param string $perfil
 * @param array $permitidos
 * @return bool
 */
function cannot($perfil, array $permitidos = []) : bool
{
    return !can($perfil, $permitidos);
}

/**
 * Verifica si el perfil es Administrador
 *
 * @param string $perfil
 * @return bool
 */
function isAdmin($perfil) : bool
{
    return $perfil === 'Administrador';
}

/**
 * Verifica si el perfil es Agente
 *
 * @param string $perfil
 * @return bool
 */
function isAgente($perfil) : bool
{
    return $perfil === 'Agentes';
}

/**
 * Verifica si el perfil es Retail
 *
 * @param string $perfil
 * @return bool
 */
function isRetail($perfil) : bool
{
    return $perfil === 'Retail';
}
