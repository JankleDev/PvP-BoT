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

interface StateTransitionInterface
{
	/**
	 * @return state
	 *               The source of this StateTransition
	 */
	public function src(): State;

	/**
	 * @return state[]
	 *                 The destinations of this StateTransition
	 */
	public function dsts(): array;

	/**
	 * @param state $s
	 *                 State to check whether it's a valid destination of this
	 *                 StateTransition
	 *
	 * @return bool
	 *              True if `$s` is a destination of this StateTransition,
	 *              False otherwise
	 */
	public function inDst(State $s): bool;
}
