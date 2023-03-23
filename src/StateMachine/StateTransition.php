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

final class StateTransition implements StateTransitionInterface
{
	/**
	 * @param State[] $dsts
	 */
	public function __construct(private State $src, private array $dsts)
	{
	}

	/**
	 * {@inheritDoc}
	 */
	public function src(): State
	{
		return $this->src;
	}

	/**
	 * {@inheritDoc}
	 */
	public function dsts(): array
	{
		return $this->dsts;
	}

	/**
	 * {@inheritDoc}
	 */
	public function inDst(State $s): bool
	{
		return \in_array($s, $this->dsts, true);
	}
}
