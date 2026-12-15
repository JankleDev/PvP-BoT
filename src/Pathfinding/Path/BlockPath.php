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

namespace PixyBoi\Pathfinding\Path;

use PixyBoi\Pathfinding\Path\Node\BlockPathNode;

final class BlockPath
{
	/**
	 * @var BlockPathNode[]
	 */
	private array $nodes = [];

	public function __construct(BlockPathNode $endNode)
	{
		$this->generatePath($endNode);
	}

	/**
	 * @return BlockPathNode[]
	 */
	public function getNodes(): array
	{
		return $this->nodes;
	}

	private function generatePath(BlockPathNode $endNode): void
	{
		$currentNode = $endNode;

		while (null !== $currentNode) {
			$this->nodes[] = $currentNode;
			$currentNode = $currentNode->getParent();
		}
		$this->nodes = \array_reverse($this->nodes);
	}
}
