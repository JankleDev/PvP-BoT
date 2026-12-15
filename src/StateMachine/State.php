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

use DomainException;
use LengthException;

final class State implements StateInterface
{
	private string $name;

	/**
	 * Create a new State.
	 *
	 * @param string $name
	 *                     Name of the State
	 *
	 * @throws domainException
	 *                         If `$name` is not a string
	 * @throws lengthException
	 *                         If `$name` is empty
	 */
	public function __construct(string $name)
	{
		if (!\is_string($name)) {
			throw new DomainException('Name must be a string');
		}

		if ('' === $name) {
			throw new LengthException('Name cannot be empty');
		}
		$this->name = $name;
	}

	/**
	 * {@inheritDoc}
	 */
	public function __toString()
	{
		return $this->getName();
	}

	/**
	 * {@inheritDoc}
	 */
	public function getName(): string
	{
		return $this->name;
	}
}
