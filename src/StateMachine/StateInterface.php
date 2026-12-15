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

namespace PixyBoi\StateMachine;

interface StateInterface
{
	/**
	 * @return string
	 *                String representation of this State object
	 */
	public function __toString(): string;

	/**
	 * @return string
	 *                Name of this State object
	 */
	public function getName(): string;
}
