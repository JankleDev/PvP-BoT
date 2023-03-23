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

namespace PixyBoi\Pathfinding\Block\Evaluator;

use PixyBoi\Pathfinding\Path\Node\BlockPathNode;
use pocketmine\block\Slab;
use pocketmine\block\Stair;
use pocketmine\world\World;

final class StairEvaluator
{
	public static function isStair(BlockPathNode $to, World $world): bool
	{
		$stairPosition = $to->getPosition($world)->add(0, -1, 0);
		$stairBlock = $world->getBlock($stairPosition);

		if ($stairBlock instanceof Stair || $stairBlock instanceof Slab) {
			return true;
		}

		return false;
	}
}
