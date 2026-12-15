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

use RuntimeException;

interface StateMachineInterface
{
	/**
	 * @return state
	 *               The current State of the StateMachine
	 */
	public function current(): State;

	/**
	 * Can we transition from the current State to the `$next` State?
	 *
	 * @param state $next
	 *                    State to check whether it's a valid transition from current State
	 *
	 * @return bool
	 *              True if transitioning from current State to `$next` State is allowed,
	 *              False otherwise
	 */
	public function can(State $next): bool;

	/**
	 * Is the current State equal to `$state`?
	 *
	 * @param state $state
	 *                     State to compare the current State against
	 *
	 * @return bool
	 *              True if current State is equal to `$state`, False otherwise
	 */
	public function is(State $state): bool;

	/**
	 * Transition the StateMachine to the `$next` State, returning the `$next`
	 * State.
	 *
	 * @param state $next
	 *                    Next State to transition the StateMachine to
	 *
	 * @throws RuntimeException
	 *                          If `$next` is not a valid transition from current
	 */
	public function transition(State $next): void;
}
