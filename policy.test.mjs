import test from 'node:test';
import assert from 'node:assert/strict';
import {decision, classify} from './policy.js';
test('essential stays available',()=>assert.equal(decision('essential'),'Allow'));
test('optional defaults off',()=>assert.equal(decision('marketing'),'Block'));
test('purposes are independent',()=>assert.deepEqual(
  classify([{category:'analytics'},{category:'marketing'}],{analytics:true}).map(x=>x.result),
  ['Allow','Block']));
test('unclassified always held',()=>assert.equal(decision('unknown',{unknown:true}),'Review'));
test('string is not explicit consent',()=>assert.equal(decision('analytics',{analytics:'true'}),'Block'));
test('inherited settings ignored',()=>assert.equal(decision('marketing',Object.create({marketing:true})),'Block'));
test('withdrawal recomputes',()=>{
  const opts={analytics:true};
  assert.equal(decision('analytics',opts),'Allow');
  opts.analytics=false;
  assert.equal(decision('analytics',opts),'Block');
});
test('null preferences keep optional purposes blocked without interrupting classification', () => {
  const inventory = ['essential', 'analytics', 'marketing', 'unknown'].map(category => ({category}));
  assert.deepEqual(classify(inventory, null).map(row => row.result),
    ['Allow', 'Block', 'Block', 'Review']);
});
