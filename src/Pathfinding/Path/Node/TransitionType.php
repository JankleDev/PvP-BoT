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

namespace PixyBoi\Pathfinding\Path\Node;

final class TransitionType
{
	public const WALK = 1;

	/**
	 * This JUMP is a simple walking jump from a block below to another block above.
	 * For a parkour jump over a hole LEAP is used.
	 */
	public const JUMP = 2;
	public const CLIMB = 3;
	public const FALL = 4;
	public const LEAP = 5;
}
