<?php

declare(strict_types=1);

/*
 *
 *    ___       ___    ___     ______
 *   / _ \_  __/ _ \  / _ )___/_  __/
 *  / ___/ |/ / ___/ / _  / _ \/ /
 * /_/   |___/_/    /____/\___/_/
 *
 *
 */

namespace PixyBoi\Main;

use PixyBoi\Main\EntityFactory;
use PixyBoi\Main\Entity\Bot;
use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;
use pocketmine\world\World;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\entity\Entity;
use pocketmine\entity\Helper;

class Loader extends PluginBase
{
	public function onEnable(): void
	{
		EntityFactory::register(
			Bot::class,
			function (World $world, CompoundTag $nbt): Entity {
				return new Bot(Helper::parseLocation($nbt, $world));
			},
			'AiPvpBot',
		);
	}
}
