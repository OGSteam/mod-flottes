<?php

function mod_flottes_production($type, array $building, array $technology, array $player, array $config)
{
    $building['coordinates'] = $building['coordinates']
        ?? $building['galaxy'] . ':' . $building['system'] . ':' . $building['row'];
    return ogame_production_building($type, $building, $technology, $player, $config);
}
