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

namespace PixyBoi;

final class Loader extends PluginBase
{
	public function onEnable(): void
	{
		EntityFactory::register(
			Bot::class,
			static function (World $world, CompoundTag $nbt): Monster {
				return new Bot(Helper::parseLocation($nbt, $world));
			},
			'AiPvpBot',
		);
	}
}
