import { test } from 'node:test';
import assert from 'node:assert/strict';
import { pageList } from './pagination.js';

test('pageList: ringkas dengan elipsis', () => {
  assert.deepEqual(pageList(1, 3), [1, 2, 3]);
  assert.deepEqual(pageList(1, 10), [1, 2, '...', 10]);
  assert.deepEqual(pageList(5, 10), [1, '...', 4, 5, 6, '...', 10]);
  assert.deepEqual(pageList(10, 10), [1, '...', 9, 10]);
});
