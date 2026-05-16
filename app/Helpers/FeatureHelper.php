<?php

namespace App\Helpers;

class FeatureHelper
{
    /**
     * Verifica se uma feature está habilitada no sistema.
     * 
     * @param string $feature Nome da feature (ex: 'production_control')
     * @return bool
     */
    public static function isEnabled(string $feature): bool
    {
        // Verifica se a feature existe no config/features.php
        $featureConfig = config("features.{$feature}");
        
        if ($featureConfig === null) {
            return false;
        }
        
        // Permite override via ENV (ex: FEATURE_PRODUCTION_CONTROL=false)
        $envKey = 'FEATURE_' . strtoupper($feature);
        $envValue = env($envKey);
        
        if ($envValue !== null) {
            return filter_var($envValue, FILTER_VALIDATE_BOOLEAN);
        }
        
        return true;
    }
    
    /**
     * Retorna lista de todas as features disponíveis.
     * 
     * @return array
     */
    public static function all(): array
    {
        return config('features', []);
    }
    
    /**
     * Verifica se múltiplas features estão habilitadas.
     * 
     * @param array $features
     * @return bool
     */
    public static function allEnabled(array $features): bool
    {
        foreach ($features as $feature) {
            if (!self::isEnabled($feature)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Verifica se pelo menos uma das features está habilitada.
     * 
     * @param array $features
     * @return bool
     */
    public static function anyEnabled(array $features): bool
    {
        foreach ($features as $feature) {
            if (self::isEnabled($feature)) {
                return true;
            }
        }
        
        return false;
    }
}
