<?php

declare(strict_types=1);

/*
 *
 *    ___       ___    ___     ______
 *   / _ \_  __/ _ \  / _ )___/_  __/
 *  / ___/ |/ / ___/ / _  / _ \/ /
 * /_/   |___/_/    /____/\___/_/
 *
 */

namespace PixyBoi\Pathfinding;

use Exception;
use PixyBoi\Pathfinding\Block\BlockAStar;
use PixyBoi\Pathfinding\Path\PathResult;
use pocketmine\world\Position;

final class Pathfinder
{
	/**
	 * @throws Exception
	 */
	public static function find(
		Position $start,
		Position $target,
		bool $canUseDiagonalMovement = false,
		bool $canUseLadders = false,
		float $heuristicImportance = 1.0,
	): PathResult {
		$pathfinder = new BlockAStar($start, $target);
		$pathfinder->setCanUseDiagonalMovement($canUseDiagonalMovement);
		$pathfinder->setCanUseLadders($canUseLadders);
		$pathfinder->setHeuristicImportance($heuristicImportance);
		$pathfinder->findPath();
		$result = new PathResult();
		$result->setDiagnose($pathfinder->getDiagnose());

		if (!$pathfinder->pathFound()) {
			$result->setFailure($pathfinder->getFailure());
		} else {
			$result->setPath($pathfinder->getPath());
		}

		return $result;
	}
}
